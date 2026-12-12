-- Import file tunggal PPDB SMK PGRI 2 Ponorogo.
-- Dapat dipakai untuk instalasi baru maupun memperbarui tabel versi lama.
-- Pembaruan kolom dan indeks bersifat kondisional agar aman diimpor ulang.

CREATE DATABASE IF NOT EXISTS db_ppdb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE db_ppdb;

CREATE TABLE IF NOT EXISTS pendaftaran (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lengkap VARCHAR(100) NOT NULL,
  nisn VARCHAR(10) NOT NULL,
  tempat_lahir VARCHAR(50) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  asal_sekolah VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  jurusan VARCHAR(10) NOT NULL,
  nomor_pendaftaran VARCHAR(20) NOT NULL,
  status_pendaftaran VARCHAR(32) NOT NULL DEFAULT 'Baru',
  catatan_admin TEXT NULL,
  dokumen_kk VARCHAR(255) NULL,
  dokumen_rapor VARCHAR(255) NULL,
  dokumen_ijazah VARCHAR(255) NULL,
  tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pendaftaran_nisn (nisn),
  UNIQUE KEY uq_nomor_pendaftaran (nomor_pendaftaran),
  KEY idx_pendaftaran_jurusan (jurusan),
  KEY idx_pendaftaran_status (status_pendaftaran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambahkan kolom baru jika tabel pendaftaran berasal dari versi lama.
SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'nomor_pendaftaran') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN nomor_pendaftaran VARCHAR(20) NULL',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'status_pendaftaran') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN status_pendaftaran VARCHAR(32) NOT NULL DEFAULT ''Baru''',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'catatan_admin') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN catatan_admin TEXT NULL',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'dokumen_kk') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN dokumen_kk VARCHAR(255) NULL',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'dokumen_rapor') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN dokumen_rapor VARCHAR(255) NULL',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND COLUMN_NAME = 'dokumen_ijazah') = 0,
  'ALTER TABLE pendaftaran ADD COLUMN dokumen_ijazah VARCHAR(255) NULL',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

-- Hapus batas dua jurusan yang dipakai skema awal. Validasi pilihan kini dilakukan di PHP.
SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND CONSTRAINT_NAME = 'chk_pendaftaran_jurusan') > 0,
  'ALTER TABLE pendaftaran DROP CONSTRAINT chk_pendaftaran_jurusan',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

-- Nomor untuk pendaftar lama dibuat dari ID, tanpa menghapus baris yang sudah ada.
UPDATE pendaftaran
SET nomor_pendaftaran = CONCAT('PPDB-', LPAD(id, 8, '0'))
WHERE nomor_pendaftaran IS NULL OR nomor_pendaftaran = '';

ALTER TABLE pendaftaran MODIFY nomor_pendaftaran VARCHAR(20) NOT NULL;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND INDEX_NAME = 'uq_nomor_pendaftaran') = 0,
  'ALTER TABLE pendaftaran ADD UNIQUE KEY uq_nomor_pendaftaran (nomor_pendaftaran)',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

SET @ddl = IF(
  (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pendaftaran' AND INDEX_NAME = 'idx_pendaftaran_status') = 0,
  'ALTER TABLE pendaftaran ADD KEY idx_pendaftaran_status (status_pendaftaran)',
  'SELECT 1'
);
PREPARE ppdb_stmt FROM @ddl; EXECUTE ppdb_stmt; DEALLOCATE PREPARE ppdb_stmt;

CREATE TABLE IF NOT EXISTS jalur_ppdb (
  kode VARCHAR(24) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT NOT NULL,
  jadwal VARCHAR(160) NOT NULL DEFAULT 'Konfirmasi kepada panitia PPDB',
  biaya VARCHAR(160) NOT NULL DEFAULT 'Konfirmasi kepada panitia PPDB',
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO jalur_ppdb (kode, nama, deskripsi, jadwal, biaya, urutan) VALUES
('reguler', 'Jalur Reguler', 'Pendaftaran umum untuk memilih program keahlian sesuai minat dan rencana masa depan.', 'Konfirmasi kepada panitia PPDB', 'Konfirmasi kepada panitia PPDB', 1),
('prestasi', 'Jalur Olahraga / Seni', 'Jalur minat dan prestasi olahraga atau seni. Tanyakan ketentuan seleksi dan dokumen pendukung kepada panitia.', 'Konfirmasi kepada panitia PPDB', 'Konfirmasi kepada panitia PPDB', 2),
('pgri', 'Jalur Anak PGRI', 'Jalur keluarga PGRI. Tanyakan persyaratan khusus dan dokumen pendukung yang perlu disiapkan.', 'Konfirmasi kepada panitia PPDB', 'Konfirmasi kepada panitia PPDB', 3),
('bidik-misi', 'Jalur Bidik Misi', 'Jalur bantuan pendidikan. Informasi kelayakan, kuota, dan berkas tersedia melalui panitia sekolah.', 'Konfirmasi kepada panitia PPDB', 'Konfirmasi kepada panitia PPDB', 4);

CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
