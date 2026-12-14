import re, hashlib, json, time, sys, requests, os
B = sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8099'
user = sys.argv[2] if len(sys.argv) > 2 else 'arko'
s = requests.Session()
h = s.get(B + '/admin/login').text
csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)
dt = re.search(r'name="device_token" value="([a-f0-9]+)" data-device-nonce="([a-f0-9]+)"', h)
tok, nonce = dt.group(1), dt.group(2)
fp = os.urandom(32).hex()
c = 0
while not hashlib.sha256(f'{nonce}:{fp}:{c}'.encode()).hexdigest().startswith('0000'):
    c += 1
time.sleep(2.2)
r = s.post(B + '/admin/login', data={'csrf_token': csrf, 'login': user, 'password': 'Test12345!', 'device_token': tok,
    'device_proof': json.dumps({'fp': fp, 'c': str(c), 'i': 3}), 'website_url': ''}, allow_redirects=False)
print('login', r.status_code, r.headers.get('Location'))
print('COOKIES', '; '.join(f'{k}={v}' for k, v in s.cookies.items()))
if len(sys.argv) > 3 and sys.argv[3] == 'migrasi':
    h = s.get(B + '/admin/sistem').text
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)
    t = time.time()
    r = s.post(B + '/admin/sistem/migrasi_buat', data={'csrf_token': csrf}, allow_redirects=True)
    m = re.search(r'data-testid="admin-flash">(.*?)<button', r.text, re.S)
    print('migrasi', round(time.time() - t, 1), 's', m.group(1).strip() if m else r.text[:300])
