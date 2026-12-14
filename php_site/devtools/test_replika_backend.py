# Server Cadangan (replika) regression tests: signed endpoints, admin panel JSON, settings, setup, WA commands.
# Run: cd /app/php_site/devtools && python3 -m pytest test_replika_backend.py -v -p no:cacheprovider
import hashlib, hmac, json, os, re, secrets, subprocess, time
import pytest, requests

PRI = "http://localhost:8099"
REP = "http://localhost:8097"
SECRET = "ab" * 32
DEV = os.path.dirname(os.path.abspath(__file__))


def login(base, user):
    out = subprocess.run(["python3", os.path.join(DEV, "login_test.py"), base, user], capture_output=True, text=True).stdout
    m = re.search(r"DESA_SESSION=(\S+)", out)
    assert m, out
    s = requests.Session()
    s.headers["Cookie"] = "DESA_SESSION=" + m.group(1)
    return s


def csrf(s, base=PRI):
    html = s.get(f"{base}/admin/server").text
    return re.search(r'name="csrf_token" value="([^"]+)"', html).group(1)


def mysql(db, sql):
    return subprocess.run(["mysql", "-uroot", db, "-Nse", sql], capture_output=True, text=True).stdout.strip()


def signed(base, action, payload, nonce=None, ts=None):
    body = json.dumps(payload).encode()
    ts = ts or str(int(time.time()))
    nonce = nonce or secrets.token_hex(16)
    msg = f"{ts}\n{nonce}\n{action}\n{hashlib.sha256(body).hexdigest()}"
    sig = hmac.new(SECRET.encode(), msg.encode(), hashlib.sha256).hexdigest()
    return requests.post(f"{base}/replika/{action.replace('_', '-')}", data=body,
                         headers={"X-RP-Time": ts, "X-RP-Nonce": nonce, "X-RP-Sig": sig}, timeout=60), nonce, ts


@pytest.fixture(scope="module")
def arko():
    return login(PRI, "arko")


# ---- Signed endpoint security ----
class TestSignedEndpoints:
    def test_manifest_unsigned_403(self):
        r = requests.post(f"{PRI}/replika/manifest", data="{}")
        assert r.status_code == 403 and r.json()["ok"] is False

    def test_manifest_signed_ok(self):
        r, _, _ = signed(PRI, "manifest", {})
        assert r.status_code == 200 and r.json()["ok"] and "news" in r.json()["tables"]
        assert not any(t.startswith("rp_") for t in r.json()["tables"])

    def test_replay_rejected(self):
        r, nonce, ts = signed(PRI, "health", {})
        assert r.status_code == 200
        r2, _, _ = signed(PRI, "health", {}, nonce=nonce, ts=ts)
        assert r2.status_code == 403

    def test_stale_timestamp_rejected(self):
        r, _, _ = signed(PRI, "health", {}, ts=str(int(time.time()) - 1000))
        assert r.status_code == 403

    def test_role_mismatch(self):
        r, _, _ = signed(REP, "manifest", {})
        assert r.status_code == 409

    def test_tick_without_key_403(self):
        assert requests.get(f"{REP}/replika/tick").status_code == 403
        assert requests.get(f"{REP}/replika/tick?k=bad").status_code == 403

    @pytest.mark.parametrize("path", ["uploads/evil.php", "uploads/x.phtml", "config/config.php", "core/App.php",
                                      "uploads/../core/x.txt", "storage/replika/node.txt", "uploads/.htaccess"])
    def test_push_file_rejects(self, path):
        import base64
        r, _, _ = signed(PRI, "push_file", {"path": path, "mtime": int(time.time()), "data": base64.b64encode(b"x").decode()})
        assert r.json()["ok"] is False, (path, r.text)

    def test_push_file_allowed_upload(self):
        import base64
        r, _, _ = signed(PRI, "push_file", {"path": "uploads/TEST_push.txt", "mtime": int(time.time()), "data": base64.b64encode(b"hi").decode()})
        assert r.json()["ok"] is True
        p = "/app/php_site/website/uploads/TEST_push.txt"
        assert open(p).read() == "hi"
        os.remove(p)

    def test_file_download_config_denied(self):
        r, _, _ = signed(PRI, "file", {"path": "config/config.php"})
        assert r.status_code == 404


# ---- Admin panel access & JSON ----
class TestPanel:
    def test_page_renders(self, arko):
        r = arko.get(f"{PRI}/admin/server")
        assert r.status_code == 200
        for tid in ["server-sync-btn", "server-test-btn", "server-cf-btn", "server-failover-btn", "server-failback-btn",
                    "base-primary", "base-replica", "battle-log", "expiry-list", "logs-list", "setup-form", "rp-settings-form", "wa-webhook-help"]:
            assert f'data-testid="{tid}"' in r.text, tid

    def test_non_super_403(self):
        s = login(PRI, "laras")
        assert s.get(f"{PRI}/admin/server").status_code == 403
        assert s.get(f"{PRI}/admin/server/data").status_code == 403

    def test_data_json(self, arko):
        d = arko.get(f"{PRI}/admin/server/data").json()
        assert d["ok"] and d["data"]["role"] == "primary" and d["data"]["replica"]["mode"] == "normal"
        assert d["data"]["serving"] == "primary" and d["data"]["peer_error"] == ""

    def test_command_no_csrf_419(self, arko):
        assert arko.post(f"{PRI}/admin/server/command", data={"action": "sync_now"}).status_code == 419
        assert arko.post(f"{PRI}/admin/server/clear-logs", data={"node": "local"}).status_code == 419

    def test_command_sync_test_cf(self, arko):
        t = csrf(arko)
        r = arko.post(f"{PRI}/admin/server/command", data={"csrf_token": t, "action": "sync_now"}, timeout=300).json()
        assert r["ok"] is True and "Sinkron" in r["message"]
        r = arko.post(f"{PRI}/admin/server/command", data={"csrf_token": t, "action": "test"}, timeout=120).json()
        assert r["ok"] is True and isinstance(r["steps"], list) and len(r["steps"]) >= 5
        r = arko.post(f"{PRI}/admin/server/command", data={"csrf_token": t, "action": "cf_check"}, timeout=60).json()
        assert r["ok"] is False and r["error"]
        r = arko.post(f"{PRI}/admin/server/command", data={"csrf_token": t, "action": "rm_rf"}).json()
        assert r["ok"] is False

    def test_logs(self, arko):
        for node in ["local", "peer"]:
            d = arko.get(f"{PRI}/admin/server/logs?node={node}&level=error&q=x").json()
            assert d["ok"] is True and isinstance(d["logs"], list), node

    def test_clear_logs_local(self, arko):
        r = arko.post(f"{PRI}/admin/server/clear-logs", data={"csrf_token": csrf(arko), "node": "local"}).json()
        assert r["ok"] is True


# ---- Settings & setup ----
class TestSettings:
    def test_settings_clamp_and_encrypt(self, arko):
        t = csrf(arko)
        r = arko.post(f"{PRI}/admin/server/settings", data={"csrf_token": t, "rp_interval_min": "999", "rp_fail_threshold": "3",
                      "rp_stable_min": "10", "rp_auto_failover": "1", "rp_auto_failback": "1", "rp_cf_token": "TEST_cf_token_plain", "rp_pin": "1234"}, allow_redirects=False)
        assert r.status_code in (302, 303)
        assert mysql("desa", "select setting_value from site_settings where setting_key='rp_interval_min'") == "60"
        enc = mysql("desa", "select setting_value from site_settings where setting_key='rp_cf_token_enc'")
        assert enc and "TEST_cf_token_plain" not in enc
        assert mysql("desa", "select setting_value from site_settings where setting_key='rp_pin_hash'").startswith("$2")
        arko.post(f"{PRI}/admin/server/settings", data={"csrf_token": t, "rp_interval_min": "0", "rp_fail_threshold": "3", "rp_stable_min": "10",
                  "rp_auto_failover": "1", "rp_auto_failback": "1"})
        assert mysql("desa", "select setting_value from site_settings where setting_key='rp_interval_min'") == "1"

    def test_bad_pin_flash(self, arko):
        t = csrf(arko)
        before = mysql("desa", "select setting_value from site_settings where setting_key='rp_pin_hash'")
        r = arko.post(f"{PRI}/admin/server/settings", data={"csrf_token": t, "rp_interval_min": "5", "rp_fail_threshold": "3", "rp_stable_min": "10",
                      "rp_auto_failover": "1", "rp_auto_failback": "1", "rp_pin": "12ab"}, allow_redirects=False)
        r = arko.get(f"{PRI}/admin/server")
        assert "4–8 angka" in r.text
        assert mysql("desa", "select setting_value from site_settings where setting_key='rp_pin_hash'") == before

    def test_setup_invalid_and_valid(self, arko):
        t = csrf(arko)
        r = arko.post(f"{PRI}/admin/server/setup", data={"csrf_token": t, "vps_url": "ftp://bad/"}, allow_redirects=False)
        r = arko.get(f"{PRI}/admin/server")
        assert "Alamat VPS harus" in r.text
        r = arko.post(f"{PRI}/admin/server/setup", data={"csrf_token": t, "vps_url": "http://localhost:8097", "primary_ip": "127.0.0.1", "vps_ip": "127.0.0.2"}, allow_redirects=False)
        r = arko.get(f"{PRI}/admin/server")
        assert "Konfigurasi disimpan" in r.text
        assert SECRET in open("/app/php_site/website/storage/replika/node.php").read()


# ---- WhatsApp commands ----
class TestWa:
    key = mysql("desa", "select setting_value from site_settings where setting_key='wa_webhook_key'")

    def wa(self, sender, msg):
        return requests.post(f"{PRI}/api/wa-webhook?key={self.key}", json={"sender": sender, "message": msg}, timeout=120).json()

    @pytest.mark.parametrize("msg", ["STATUS", "BANTUAN", "LOG", "SINKRON", "PINDAH VPS 0000", "PINDAH VPS"])
    def test_super_admin_commands(self, msg):
        assert self.wa("6282112578358", msg).get("status") == "command"
        assert mysql("desa_vps", "select v from rp_state where k='mode'") == "normal"

    def test_unregistered_sender(self):
        assert self.wa("628111111111", "STATUS").get("status") != "command"

    def test_activity_logged(self):
        assert int(mysql("desa", "select count(*) from activity_logs where module='server' and description like 'Perintah WA%'")) > 0
