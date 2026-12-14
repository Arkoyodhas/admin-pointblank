# T1 regression tests: Desa Sambi PHP site - login/CSRF, logout, migration, Pusat Komando JSON API, threats, settings, cron
import hashlib, json, os, re, subprocess, time, random
import pytest, requests

B = os.environ.get('DESA_BASE', 'http://localhost:8099')
WEB = '/app/php_site/website'


def rand_ip():
    return f"198.51.100.{random.randint(2, 250)}"


def mysql(sql):
    return subprocess.run(['mysql', '-uroot', '-N', 'desa', '-e', sql], capture_output=True, text=True).stdout.strip()


def login(user, xff=None):
    s = requests.Session()
    if xff:
        s.headers['X-Forwarded-For'] = xff
    h = s.get(B + '/admin/login').text
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)
    dt = re.search(r'name="device_token" value="([a-f0-9]+)" data-device-nonce="([a-f0-9]+)"', h)
    tok, nonce = dt.group(1), dt.group(2)
    fp = os.urandom(32).hex(); c = 0
    while not hashlib.sha256(f'{nonce}:{fp}:{c}'.encode()).hexdigest().startswith('0000'):
        c += 1
    time.sleep(2.2)
    r = s.post(B + '/admin/login', data={'csrf_token': csrf, 'login': user, 'password': 'Test12345!', 'device_token': tok,
               'device_proof': json.dumps({'fp': fp, 'c': str(c), 'i': 3}), 'website_url': ''}, allow_redirects=False)
    assert r.status_code == 302 and r.headers['Location'].endswith('/admin/dashboard'), (r.status_code, r.headers.get('Location'))
    return s


def page_csrf(s, path='/admin/komando'):
    h = s.get(B + path).text
    return re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)


@pytest.fixture(scope='module')
def su():
    s = login('arko', rand_ip())
    s.headers.pop('X-Forwarded-For', None)
    return s


@pytest.fixture(scope='module')
def su_csrf(su):
    return page_csrf(su)


def post(s, path, csrf, **data):
    d = dict(data)
    if csrf is not None:
        d['csrf_token'] = csrf
    return s.post(B + path, data=d, headers={'X-Requested-With': 'XMLHttpRequest'}, allow_redirects=False)


# --- Auth / CSRF ---
def test_stale_csrf_login_redirects_with_flash():
    s = requests.Session()
    s.get(B + '/admin/login')
    r = s.post(B + '/admin/login', data={'csrf_token': 'deadbeef', 'login': 'arko', 'password': 'x'}, allow_redirects=False)
    assert r.status_code == 302 and r.headers['Location'].endswith('/admin/login')
    h = s.get(B + '/admin/login').text
    assert 'kedaluwarsa' in h and 'name="csrf_token"' in h


def test_no_cookie_login_post_not_419():
    r = requests.post(B + '/admin/login', data={'csrf_token': 'x', 'login': 'arko', 'password': 'x'}, allow_redirects=False)
    assert r.status_code == 302


def test_admin_no_store_header(su):
    r = su.get(B + '/admin/dashboard')
    assert r.status_code == 200
    assert 'no-store' in r.headers.get('Cache-Control', '')


def test_logout_without_token_redirects_dashboard():
    s = login('laras', rand_ip())
    r = s.get(B + '/admin/logout', allow_redirects=False)
    assert r.status_code == 302 and r.headers['Location'].endswith('/admin/dashboard')
    assert s.get(B + '/admin/dashboard', allow_redirects=False).status_code == 200
    h = s.get(B + '/admin/dashboard').text
    m = re.search(r'admin/logout\?t=([a-f0-9]+)', h)
    assert m, 'logout link with token missing'
    r = s.get(B + '/admin/logout?t=' + m.group(1), allow_redirects=False)
    assert r.headers['Location'].endswith('/admin/login')
    assert s.get(B + '/admin/dashboard', allow_redirects=False).status_code == 302


# --- RBAC ---
def test_laras_forbidden_komando():
    s = login('laras', rand_ip())
    assert s.get(B + '/admin/komando', allow_redirects=False).status_code == 403
    assert s.get(B + '/admin/komando/data', allow_redirects=False).status_code == 403


# --- Regression pages ---
@pytest.mark.parametrize('path', ['/admin/dashboard', '/admin/sistem', '/admin/komando'])
def test_admin_pages_200(su, path):
    assert su.get(B + path, allow_redirects=False).status_code == 200


def test_public_home_200():
    assert requests.get(B + '/').status_code == 200


# --- Komando JSON ---
def test_data_endpoint(su):
    r = su.get(B + '/admin/komando/data')
    j = r.json()
    assert j['ok'] is True and isinstance(j['data'], dict)
    print(sorted(j['data'].keys()))


@pytest.mark.parametrize('ep', ['scan', 'monitor-add', 'monitor-toggle', 'monitor-delete', 'block-ip', 'unblock-ip', 'test-wa', 'summary-now'])
def test_endpoints_reject_bad_csrf(su, ep):
    r = post(su, '/admin/komando/' + ep, 'bad')
    assert r.status_code == 419
    assert r.json()['ok'] is False


def test_scan(su, su_csrf):
    j = post(su, '/admin/komando/scan', su_csrf).json()
    assert j['ok'] is True and j['result']['skipped'] is False


def test_monitor_crud(su, su_csrf):
    bad = post(su, '/admin/komando/monitor-add', su_csrf, name='TEST_x', url='javascript:alert(1)').json()
    assert bad['ok'] is False
    j = post(su, '/admin/komando/monitor-add', su_csrf, name='TEST_Mon', url='https://example.com/').json()
    assert post(su, '/admin/komando/monitor-add', su_csrf, name='TEST_Bad', url='http://127.0.0.1/').json()['ok'] is False
    assert j['ok'] is True
    mid = int(mysql("select id from cc_monitors where name='TEST_Mon' order by id desc limit 1"))
    try:
        assert mysql(f"select last_status from cc_monitors where id={mid}") == 'up'
        post(su, '/admin/komando/monitor-toggle', su_csrf, id=mid)
        assert mysql(f"select is_active from cc_monitors where id={mid}") == '0'
    finally:
        j = post(su, '/admin/komando/monitor-delete', su_csrf, id=mid).json()
        assert j['ok'] is True
        assert mysql(f"select count(*) from cc_monitors where id={mid}") == '0'


def test_threat_detect_block_unblock(su, su_csrf):
    ip = '203.0.113.77'
    for p in ['/wp-login.php', '/.env', '/?id=1%20UNION%20SELECT%201']:
        requests.get(B + p, headers={'X-Forwarded-For': ip})
    assert int(mysql(f"select count(*) from cc_security_events where ip='{ip}'")) >= 3
    th = [t for t in su.get(B + '/admin/komando/data').json()['data']['threats'] if t['ip'] == ip]
    assert th and th[0]['blocked'] is False, th
    try:
        j = post(su, '/admin/komando/block-ip', su_csrf, ip=ip, reason='TEST_block').json()
        assert j['ok'] is True
        assert [t for t in j['data']['threats'] if t['ip'] == ip][0]['blocked'] is True
        assert requests.get(B + '/', headers={'X-Forwarded-For': ip}).status_code in (403, 429)
    finally:
        j = post(su, '/admin/komando/unblock-ip', su_csrf, ip=ip).json()
        assert j['ok'] is True
        mysql(f"delete from cc_security_events where ip='{ip}'")


def test_block_own_ip_refused(su, su_csrf):
    j = post(su, '/admin/komando/block-ip', su_csrf, ip='127.0.0.1', reason='x').json()
    assert j['ok'] is False
    j = post(su, '/admin/komando/block-ip', su_csrf, ip='not-an-ip').json()
    assert j['ok'] is False


def test_bruteforce_detect():
    ip = '203.0.113.88'
    mysql("insert into activity_logs (action,module,description,ip_address,created_at) values " +
          ",".join([f"('login_gagal','auth','TEST_bf','{ip}',NOW())"] * 5))
    try:
        s = login('arko', rand_ip())
        th = [t for t in s.get(B + '/admin/komando/data').json()['data']['threats'] if t['ip'] == ip]
        assert th and th[0]['kind'] == 'bruteforce'
    finally:
        mysql(f"delete from activity_logs where ip_address='{ip}' and description='TEST_bf'")


def test_test_wa_fake_token(su, su_csrf):
    j = post(su, '/admin/komando/test-wa', su_csrf).json()
    print(j)
    assert j['ok'] is False and 'message' in j


def test_summary_now(su, su_csrf):
    j = post(su, '/admin/komando/summary-now', su_csrf).json()
    print(j)
    assert j['ok'] is False and 'message' in j


def test_settings_sanitize(su, su_csrf):
    orig_site = mysql("select setting_value from site_settings where setting_key='cc_site_url'")
    try:
        r = su.post(B + '/admin/komando/settings', data={'csrf_token': su_csrf, 'cc_wa_targets': '0812-3456-7890, abc, 628111222333',
                    'cc_summary_time': '25:99', 'cc_city': '<b>Sragen</b>', 'cc_site_url': 'ftp://x', 'cc_summary_enabled': '1',
                    'cc_cooldown_min': '1', 'cc_flood_threshold': '999999'}, allow_redirects=False)
        assert r.status_code == 302
        g = lambda k: mysql(f"select setting_value from site_settings where setting_key='{k}'")
        assert g('cc_wa_targets') == '6281234567890,628111222333'
        assert g('cc_summary_time') == '06:30'
        assert g('cc_city') == 'Sragen'
        assert g('cc_cooldown_min') == '5' and g('cc_flood_threshold') == '5000'
        assert g('cc_alert_down') == '0' and g('cc_summary_enabled') == '1'
        r = su.post(B + '/admin/komando/settings', data={'csrf_token': su_csrf, 'cc_summary_time': '07:15', 'cc_city': 'Sragen'}, allow_redirects=False)
        assert g('cc_summary_time') == '07:15'
    finally:
        mysql("delete from site_settings where setting_key in ('cc_wa_targets','cc_summary_time','cc_city','cc_summary_enabled','cc_alert_down','cc_alert_attack','cc_cooldown_min','cc_flood_threshold')")
        mysql(f"update site_settings set setting_value='{orig_site}' where setting_key='cc_site_url'")


# --- Cron ---
def test_cron_cli_and_http():
    out = subprocess.run(['php', 'tools/cron-komando.php', '--force'], cwd=WEB, capture_output=True, text=True).stdout
    line = out.strip().splitlines()[-1]
    j = json.loads(line[line.index('{'):])
    assert j['skipped'] is False
    r = requests.get(B + '/tools/cron-komando.php')
    assert r.status_code in (403, 404) and 'skipped' not in r.text
