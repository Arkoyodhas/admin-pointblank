import re, subprocess

DB = 'desa_clean'
def q(sql):
    return subprocess.run(['mysql', '-uroot', '-N', '-B', '--raw', DB, '-e', sql], capture_output=True, text=True, check=True).stdout

tables = [t for t in q("SHOW FULL TABLES WHERE Table_type='BASE TABLE'").splitlines()]
tables = [t.split('\t')[0] for t in tables if t]
head = ("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n")
create_out = ["-- STRUKTUR DATABASE WEBSITE DESA (tanpa data). Aman: hanya membuat tabel yang BELUM ada,\n-- tidak menghapus/mengubah tabel maupun isi database yang sudah ada.\n-- Impor: phpMyAdmin > pilih database > Import > file ini.\n\n" + head]
alter_out = ["-- PEMBARUAN KOLOM & INDEKS untuk database desa versi lama (MariaDB 10.3+).\n-- Hanya MENAMBAH kolom/indeks yang belum ada; tidak menghapus kolom atau data.\n-- Impor SETELAH struktur-database.sql.\n\n" + head]
for t in tables:
    ddl = q(f"SHOW CREATE TABLE `{t}`").split('\t', 1)[1].replace('\\n', '\n')
    ddl = re.sub(r'^CREATE TABLE ', 'CREATE TABLE IF NOT EXISTS ', ddl)
    ddl = re.sub(r' AUTO_INCREMENT=\d+', '', ddl)
    create_out.append(f"-- {t}\n{ddl};\n\n")
    lines = ddl.split('\n')[1:-1]
    alters = []
    for ln in lines:
        s = ln.strip().rstrip(',')
        m = re.match(r'^`([^`]+)` (.+)$', s)
        if m:
            if 'AUTO_INCREMENT' in m.group(2):
                continue
            alters.append(f"ADD COLUMN IF NOT EXISTS {s}")
        elif re.match(r'^(KEY|FULLTEXT KEY|SPATIAL KEY) ', s):
            alters.append('ADD ' + re.sub(r'^((?:FULLTEXT |SPATIAL )?KEY) ', r'\1 IF NOT EXISTS ', s))
    if alters:
        alter_out.append(f"ALTER TABLE `{t}`\n  " + ",\n  ".join(alters) + ";\n\n")
create_out.append("SET FOREIGN_KEY_CHECKS=1;\n")
alter_out.append("SET FOREIGN_KEY_CHECKS=1;\n")
open('/app/php_site/dist/struktur/struktur-database.sql', 'w').write(''.join(create_out))
open('/app/php_site/dist/struktur/update-kolom-database-lama.sql', 'w').write(''.join(alter_out))
print(len(tables), 'tables')
