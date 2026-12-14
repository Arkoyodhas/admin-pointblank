#!/usr/bin/env bash
# Pemasang Server Cadangan (VPS Debian 12 + 1Panel) — Website Desa
# Jalankan sebagai root:  bash /path/situs/tools/vps-install.sh
set -euo pipefail

c_ok() { printf "\033[1;32m✔ %s\033[0m\n" "$*"; }
c_warn() { printf "\033[1;33m! %s\033[0m\n" "$*"; }
c_err() { printf "\033[1;31m✖ %s\033[0m\n" "$*"; }
ask() { local p="$1" d="${2:-}" v; read -r -p "$p${d:+ [$d]}: " v; echo "${v:-$d}"; }

[ "$(id -u)" -eq 0 ] || { c_err "Jalankan sebagai root (sudo -i)."; exit 1; }
grep -qi 'debian' /etc/os-release || c_warn "Skrip diuji untuk Debian 12; lanjut dengan risiko sendiri."

echo "=============================================="
echo "  PEMASANG SERVER CADANGAN WEBSITE DESA"
echo "=============================================="

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DEFAULT_SITE="$(dirname "$SCRIPT_DIR")"
SITE_DIR="$(ask 'Folder situs di VPS (berisi index.php)' "$DEFAULT_SITE")"
[ -f "$SITE_DIR/index.php" ] && [ -f "$SITE_DIR/tools/replika-setup.php" ] || { c_err "Kode website belum ada di $SITE_DIR. Upload & ekstrak zip kode lewat 1Panel > Website > Folder situs dulu."; exit 1; }
c_ok "Kode website ditemukan."

if ! command -v php >/dev/null 2>&1; then
  c_warn "PHP CLI belum ada di host, memasang (untuk cron)..."
  apt-get update -qq && DEBIAN_FRONTEND=noninteractive apt-get install -y -qq php-cli php-mysql php-curl php-mbstring php-zip php-gd php-xml >/dev/null
fi
php -r 'exit(PHP_VERSION_ID >= 80000 ? 0 : 1);' || { c_err "PHP host harus 8.0+"; exit 1; }
for ext in pdo_mysql curl mbstring openssl; do php -m | grep -qi "^$ext$" || { c_err "Ekstensi PHP $ext belum aktif"; exit 1; }; done
c_ok "PHP CLI $(php -r 'echo PHP_VERSION;') siap."

echo
echo "--- DATABASE VPS (buat dulu di 1Panel > Database > MySQL/MariaDB) ---"
command -v docker >/dev/null 2>&1 && { echo "Container database yang terdeteksi:"; docker ps --format '  {{.Names}}  ({{.Ports}})' | grep -Ei 'mysql|maria' || true; }
DB_NAME="$(ask 'Nama database')"
DB_USER="$(ask 'User database')"
read -r -s -p "Password database: " DB_PASS; echo
DB_HOST_WEB="$(ask 'Host DB untuk website (nama container 1Panel, mis. 1Panel-mariadb-xxxx)' 'localhost')"
DB_HOST_CLI="$(ask 'Host DB untuk cron di host (port yang dibuka 1Panel)' '127.0.0.1')"

php -r '
$f = $argv[1] . "/config/config.php";
$c = is_file($f) ? (array) include $f : [];
$c["db_host"] = $argv[2]; $c["db_name"] = $argv[3]; $c["db_user"] = $argv[4]; $c["db_pass"] = $argv[5]; $c["base_url"] = "";
if (empty($c["app_key"])) $c["app_key"] = bin2hex(random_bytes(32));
file_put_contents($f, "<?php\n// Konfigurasi SERVER CADANGAN (VPS)\nreturn " . var_export($c, true) . ";\n");
' "$SITE_DIR" "$DB_HOST_WEB" "$DB_NAME" "$DB_USER" "$DB_PASS"
c_ok "config/config.php ditulis."
c_warn "PENTING: samakan 'app_key' & 'face_encryption_key' dengan config.php server utama agar login wajah/ingat-saya tetap berlaku."

php -r 'try { new PDO("mysql:host=".$argv[1].";dbname=".$argv[2].";charset=utf8mb4", $argv[3], $argv[4]); } catch (Throwable $e) { fwrite(STDERR, $e->getMessage()."\n"); exit(1); }' "$DB_HOST_CLI" "$DB_NAME" "$DB_USER" "$DB_PASS" \
  && c_ok "Koneksi database dari host berhasil." || { c_err "Host $DB_HOST_CLI tidak bisa konek ke database. Buka port database di 1Panel (Database > Setting > Port) lalu ulangi."; exit 1; }

echo
echo "--- SAMBUNGAN KE SERVER UTAMA ---"
PRIMARY_URL="$(ask 'Alamat website utama' 'https://')"
PRIMARY_IP="$(ask 'IP shared hosting (lihat cPanel > Shared IP Address)')"
VPS_IP_GUESS="$(curl -s --max-time 5 https://api.ipify.org || true)"
VPS_URL="$(ask 'Alamat VPS (domain cadangan)' 'https://')"
VPS_IP="$(ask 'IP publik VPS' "$VPS_IP_GUESS")"
SECRET="$(ask 'Kunci rahasia (salin dari Admin > Server Cadangan di server utama)')"

OWNER_UID="$(stat -c %u "$SITE_DIR/index.php")"; OWNER_GID="$(stat -c %g "$SITE_DIR/index.php")"
mkdir -p "$SITE_DIR/storage/replika" "$SITE_DIR/storage/logs" "$SITE_DIR/storage/sessions" "$SITE_DIR/storage/cache"
chown -R "$OWNER_UID:$OWNER_GID" "$SITE_DIR"
RUN="setpriv --reuid=$OWNER_UID --regid=$OWNER_GID --clear-groups"

$RUN php "$SITE_DIR/tools/replika-setup.php" --primary="$PRIMARY_URL" --primary-ip="$PRIMARY_IP" --vps-url="$VPS_URL" --vps-ip="$VPS_IP" --secret="$SECRET" --cli-db-host="$DB_HOST_CLI"

echo
echo "--- SINKRON PERTAMA (bisa beberapa menit) ---"
for i in 1 2 3; do $RUN php "$SITE_DIR/tools/replika-cron.php" --sync | tail -n 20 && break || sleep 5; done

cat > /etc/cron.d/desa-replika <<CRON
# Penjaga server cadangan website desa (tiap menit)
* * * * * root $RUN php $SITE_DIR/tools/replika-cron.php >> /var/log/desa-replika.log 2>&1
CRON
chmod 644 /etc/cron.d/desa-replika
cat > /etc/logrotate.d/desa-replika <<ROT
/var/log/desa-replika.log { weekly rotate 4 compress missingok notifempty }
ROT
c_ok "Cron terpasang: /etc/cron.d/desa-replika (log: /var/log/desa-replika.log)"

echo
echo "=============================================="
c_ok "SELESAI. Buka Admin > Server Cadangan di website utama, lalu tekan UJI COBA FAILOVER."
echo "Alternatif cron lewat 1Panel (Cron Job > tipe URL, tiap menit):"
echo "  $VPS_URL/replika/tick?k=$(php -r 'echo hash_hmac("sha256","tick",$argv[1]);' "$SECRET")"
echo "=============================================="
