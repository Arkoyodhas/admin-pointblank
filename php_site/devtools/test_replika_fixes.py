# Server Cadangan regression for iteration_2 fixes: push unique-key collision, settings PIN guard, log classification, delta sync.
# Run: cd /app/php_site/devtools && python3 -m pytest test_replika_fixes.py -v -p no:cacheprovider
import json, subprocess
from test_replika_backend import login, csrf, mysql, signed, PRI, REP

RSITE = "/app/php_site/replica_site"


def php(code, cwd=RSITE):
    return subprocess.run(["php", "-r", code], capture_output=True, text=True, cwd=cwd).stdout


# FIX 1: push row with new PK colliding on UNIQUE key -> no 500, conflict counted, bad row reported, batch continues
def test_push_unique_collision_and_bad_row():
    val = mysql("desa", "select setting_value from site_settings where setting_key='village_name'")
    rows = [{"id": 9999992, "setting_key": "village_name", "setting_value": val},
            {"id": 9999993, "setting_key": "x" * 5000, "setting_value": "bad"},
            {"id": 9999995, "setting_key": "TEST_rp_fix_row", "setting_value": "ok"}]
    try:
        r, _, _ = signed(PRI, "push", {"table": "site_settings", "since": "2000-01-01 00:00:00", "rows": rows})
        assert r.status_code == 200, r.text
        j = r.json()
        assert j["ok"] is True and j["conflicts"] >= 1 and j["failed"] == 1 and j["inserted"] == 1
        assert mysql("desa", "select count(*) from site_settings where setting_key='village_name'") == "1"
        assert mysql("desa", "select count(*) from site_settings where id in (9999992,9999993)") == "0"
    finally:
        mysql("desa", "delete from site_settings where id=9999995 and setting_key='TEST_rp_fix_row'")


# FIX 5: invalid PIN aborts the whole save
def test_bad_pin_saves_nothing():
    s = login(PRI, "arko")
    before = mysql("desa", "select setting_value from site_settings where setting_key='rp_interval_min'")
    s.post(f"{PRI}/admin/server/settings", data={"csrf_token": csrf(s), "rp_interval_min": "23", "rp_stable_min": "3", "rp_pin": "ab"}, allow_redirects=False)
    assert mysql("desa", "select setting_value from site_settings where setting_key='rp_interval_min'") == before
    assert "4–8 angka" in s.get(f"{PRI}/admin/server").text


# FIX 6: 'DB error ... SQLSTATE' app lines are classified as error
def test_db_error_line_is_error():
    f = "/app/php_site/website/storage/logs/php-error.log"
    line = "[14-Dec-2026 10:00:00 Asia/Jakarta] DB error [TEST_fixlog] /x | SQLSTATE[42S02]: not found @ y\n"
    open(f, "a").write(line)
    try:
        s = login(PRI, "arko")
        d = s.get(f"{PRI}/admin/server/logs?node=local&level=error&q=TEST_fixlog").json()
        assert d["ok"] and d["logs"] and d["logs"][0]["level"] == "error"
    finally:
        txt = open(f).read().replace(line, "")
        open(f, "w").write(txt)


# FIX 4 + regression: replica-local writes do not cause full refetch; second sync is a no-op
def test_sync_after_replica_local_write():
    run = lambda *a: subprocess.run(["php", "tools/replika-cron.php", *a], capture_output=True, text=True, cwd=RSITE, timeout=250).stdout
    run("--sync")
    run("--test")
    out = run("--sync")
    j = json.loads(out[out.index("{"):])
    assert j["sync"]["rows"] < 50, j
    out = run("--sync")
    j = json.loads(out[out.index("{"):])
    assert j["sync"]["tables"] == 0 and j["sync"]["rows"] == 0, j
