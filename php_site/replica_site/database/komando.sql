-- Pusat Komando Superadmin (tabel baru; tidak mengubah/menghapus tabel lama).
-- Tabel juga dibuat otomatis saat menu Pusat Komando pertama kali dibuka.
CREATE TABLE IF NOT EXISTS cc_monitors (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  url VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_status VARCHAR(10) NOT NULL DEFAULT 'unknown',
  last_code INT NOT NULL DEFAULT 0,
  last_ms INT NOT NULL DEFAULT 0,
  last_error VARCHAR(255) DEFAULT NULL,
  fail_count INT NOT NULL DEFAULT 0,
  last_checked_at DATETIME DEFAULT NULL,
  last_change_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cc_checks (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  monitor_id INT UNSIGNED NOT NULL DEFAULT 0,
  status VARCHAR(10) NOT NULL,
  code INT NOT NULL DEFAULT 0,
  ms INT NOT NULL DEFAULT 0,
  checked_at DATETIME NOT NULL,
  KEY idx_cc_checks (monitor_id, checked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cc_security_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  type VARCHAR(30) NOT NULL,
  path VARCHAR(255) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  created_at DATETIME NOT NULL,
  KEY idx_cc_ev_ip (ip, created_at),
  KEY idx_cc_ev_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Server Cadangan (riwayat & status lokal tiap server; tidak ikut sinkron)
CREATE TABLE IF NOT EXISTS rp_state (
  k VARCHAR(60) NOT NULL PRIMARY KEY,
  v MEDIUMTEXT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rp_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(20) NOT NULL,
  level VARCHAR(10) NOT NULL DEFAULT 'info',
  message VARCHAR(500) NOT NULL,
  meta TEXT NULL,
  created_at DATETIME NOT NULL,
  KEY idx_rp_ev (type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
