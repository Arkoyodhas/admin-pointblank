# PRD — Desa Sambi (PHP/MySQL) fixes + Pusat Komando
## Original problem
Analyze/fix uploaded PHP site: (1) migration package error "2006 MySQL server has gone away"; (2) admin login "Sesi kedaluwarsa atau token tidak valid"; (3) game-HUD (Point Blank style) superadmin Command Center: daily schedule, realtime server monitor/attacks, weather, useful extras, WhatsApp notifications via existing Fonnte; (4) full security audit + fixes.
## Architecture
Plain PHP 8 MVC (index.php front controller, core/, controllers/, views/), MySQL via PDO. Working copy /app/php_site/website; local test via php -S :8099 + local MariaDB (db desa). Deliverables in /app/php_site/dist and /app/frontend/public/downloads.
## Implemented (2026-12-14)
- Session save_path fallback (root cause of login 419), no-store admin headers, soft CSRF on login, CSRF rotate.
- DB auto-reconnect (db_stmt/db_ping), chunked migration dump, byte-limited INSERTs, TZ fix, STORE media in zip, friendly errors.
- Security: trusted-proxy IP, per-IP failed-login limit, flash sanitize, SVG hardening + CSP, .htaccess blocks, logout token, superadmin-only DB errors, HSTS/CSP.
- Pusat Komando (/admin/komando): score/rank, radar, kill feed + block IP, missions (agendas+tasks), Open-Meteo weather, monitors (SSRF guarded), activity, logistics, settings; WA alerts (down/up, attack, disk) + daily summary; cron tools/cron-komando.php; database/komando.sql.
- Testing: 27/27 backend checks, UI verified.
## Backlog
P1: uptime/response history charts, weekly WA report, auto-block IP. P2: multiple WA recipients by role, WA reply commands ("STATUS"), DB size alerts.
## 2026-12-14 (iter 2)
- Delivered code-only zip (no images/video/audio/uploads) + database-lengkap.sql (original data + all runtime schema migrations applied + cc_* tables; verified import 100/100 tables). Fixed tools/check_admin_integrity.php wrong table `gallery` -> `galleries`.
- Download: /app/frontend/public/downloads/kode-lengkap-desa-sambi-20261214.zip
