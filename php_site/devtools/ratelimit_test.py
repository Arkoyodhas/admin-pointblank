# T1: persistent per-IP admin login rate limit (20 / 15 min); uses fake user + spoofed XFF (localhost is trusted proxy)
import re, requests
B = 'http://localhost:8099'
IP = '203.0.113.55'
last = ''
for i in range(22):
    s = requests.Session(); s.headers['X-Forwarded-For'] = IP
    h = s.get(B + '/admin/login').text
    csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)
    s.post(B + '/admin/login', data={'csrf_token': csrf, 'login': 'TEST_nouser', 'password': 'x'}, allow_redirects=False)
    m = re.search(r'data-testid="login-flash">(.*?)</div>', s.get(B + '/admin/login').text, re.S)
    last = m.group(1).strip() if m else ''
    if i in (0, 19, 20, 21):
        print(i + 1, last)
s = requests.Session(); s.headers['X-Forwarded-For'] = '203.0.113.56'
h = s.get(B + '/admin/login').text
csrf = re.search(r'name="csrf_token" value="([a-f0-9]+)"', h).group(1)
s.post(B + '/admin/login', data={'csrf_token': csrf, 'login': 'TEST_nouser', 'password': 'x'})
m = re.search(r'data-testid="login-flash">(.*?)</div>', s.get(B + '/admin/login').text, re.S)
print('other ip', m.group(1).strip() if m else '')
