-- =====================================================
-- RENTALIN - Sistem Informasi Manajemen Penyewaan Alat
-- Database : rental_alat
-- Cara pakai: phpMyAdmin > tab Import > pilih file ini
-- =====================================================

CREATE DATABASE IF NOT EXISTS rental_alat
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rental_alat;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pengembalian;
DROP TABLE IF EXISTS penyewaan;
DROP TABLE IF EXISTS penyewa;
DROP TABLE IF EXISTS alat;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS konfigurasi;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE kategori (
  id_kategori   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(50)  NOT NULL,
  PRIMARY KEY (id_kategori),
  UNIQUE KEY uq_nama_kategori (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE alat (
  id_alat             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  id_kategori         INT UNSIGNED  NOT NULL,
  nama_alat           VARCHAR(100)  NOT NULL,
  deskripsi           TEXT          NULL,
  stok_total          INT UNSIGNED  NOT NULL DEFAULT 0,
  stok_tersedia       INT UNSIGNED  NOT NULL DEFAULT 0,
  harga_sewa_per_hari DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status              ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_alat),
  KEY idx_alat_nama (nama_alat),
  KEY idx_alat_kategori (id_kategori),
  CONSTRAINT fk_alat_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori (id_kategori)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_stok CHECK (stok_tersedia <= stok_total),
  CONSTRAINT chk_harga CHECK (harga_sewa_per_hari >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE penyewa (
  id_penyewa   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_penyewa VARCHAR(100) NOT NULL,
  no_telepon   VARCHAR(20)  NOT NULL,
  created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_penyewa),
  KEY idx_penyewa_nama (nama_penyewa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE penyewaan (
  id_penyewaan            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  kode_transaksi          VARCHAR(20)   NOT NULL,
  id_alat                 INT UNSIGNED  NOT NULL,
  id_penyewa              INT UNSIGNED  NOT NULL,
  jumlah                  INT UNSIGNED  NOT NULL DEFAULT 1,
  tanggal_sewa            DATE          NOT NULL,
  tanggal_rencana_kembali DATE          NOT NULL,
  durasi_hari             INT UNSIGNED  NOT NULL,
  harga_per_hari          DECIMAL(12,2) NOT NULL,
  total_biaya_sewa        DECIMAL(12,2) NOT NULL,
  status                  ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
  created_at              TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_penyewaan),
  UNIQUE KEY uq_kode_transaksi (kode_transaksi),
  KEY idx_penyewaan_alat (id_alat),
  KEY idx_penyewaan_penyewa (id_penyewa),
  KEY idx_penyewaan_status (status),
  KEY idx_penyewaan_periode (tanggal_sewa, tanggal_rencana_kembali),
  CONSTRAINT fk_penyewaan_alat FOREIGN KEY (id_alat)
    REFERENCES alat (id_alat)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_penyewaan_penyewa FOREIGN KEY (id_penyewa)
    REFERENCES penyewa (id_penyewa)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_tanggal CHECK (tanggal_rencana_kembali > tanggal_sewa),
  CONSTRAINT chk_jumlah CHECK (jumlah >= 1),
  CONSTRAINT chk_durasi CHECK (durasi_hari >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengembalian (
  id_pengembalian        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  id_penyewaan           INT UNSIGNED  NOT NULL,
  tanggal_kembali_aktual DATE          NOT NULL,
  hari_terlambat         INT UNSIGNED  NOT NULL DEFAULT 0,
  tarif_denda_per_hari   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  total_denda            DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  total_pembayaran       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  created_at             TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pengembalian),
  UNIQUE KEY uq_pengembalian_penyewaan (id_penyewaan),
  CONSTRAINT fk_pengembalian_penyewaan FOREIGN KEY (id_penyewaan)
    REFERENCES penyewaan (id_penyewaan)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE konfigurasi (
  kunci VARCHAR(50)  NOT NULL,
  nilai VARCHAR(100) NOT NULL,
  PRIMARY KEY (kunci)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATA AWAL (master data saja, tanpa transaksi palsu)
INSERT INTO konfigurasi (kunci, nilai) VALUES ('tarif_denda_per_hari', '20000');

INSERT INTO kategori (nama_kategori) VALUES
  ('Alat Konstruksi'), ('Alat Elektronik'), ('Alat Kebun'), ('Alat Pesta');

INSERT INTO alat
  (id_kategori, nama_alat, deskripsi, stok_total, stok_tersedia, harga_sewa_per_hari, status)
VALUES
  (1, 'Bor Listrik',      'Bor listrik 13 mm lengkap dengan mata bor.',  5, 5,  35000.00, 'aktif'),
  (1, 'Mesin Gerinda',    'Gerinda tangan 4 inci.',                      3, 3,  30000.00, 'aktif'),
  (2, 'Proyektor',        'Proyektor 3500 lumens dengan kabel HDMI.',    4, 4,  75000.00, 'aktif'),
  (2, 'Speaker Portable', 'Speaker aktif dengan mikrofon nirkabel.',     6, 6,  50000.00, 'aktif'),
  (3, 'Mesin Potong Rumput', 'Mesin potong rumput bensin.',              2, 2,  60000.00, 'aktif'),
  (4, 'Tenda Lipat 3x3',  'Tenda lipat ukuran 3x3 meter.',               8, 8,  45000.00, 'aktif');
