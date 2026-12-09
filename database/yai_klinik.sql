-- Skema Basis Data MySQL untuk Portal Admin Klinik Y.A.I KLINIK
-- Jalankan `php yii migrate` untuk membuat tabel + data awal otomatis,
-- atau impor skema ini jika menggunakan MySQL/phpMyAdmin secara manual.

CREATE DATABASE IF NOT EXISTS `yai_klinik` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `yai_klinik`;

CREATE TABLE IF NOT EXISTS `pengguna` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `no_hp` VARCHAR(32) NOT NULL DEFAULT '',
  `password_hash` VARCHAR(255) NOT NULL,
  `peran` VARCHAR(20) NOT NULL DEFAULT 'pasien',
  `auth_key` VARCHAR(32) NOT NULL DEFAULT '',
  `created_at` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dokter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pengguna_id` INT NOT NULL UNIQUE,
  `spesialisasi` VARCHAR(120) NOT NULL,
  `poli` VARCHAR(120) NOT NULL,
  `layanan_utama` VARCHAR(80) NOT NULL,
  `no_str` VARCHAR(64) NOT NULL,
  `pengalaman_tahun` INT NOT NULL DEFAULT 5,
  `bio` TEXT NOT NULL,
  CONSTRAINT `fk_dokter_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jadwal_dokter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `dokter_id` INT NOT NULL,
  `hari` INT NOT NULL,
  `jam_slot` VARCHAR(32) NOT NULL,
  `kuota` INT NOT NULL DEFAULT 5,
  `aktif` TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT `fk_jadwal_dokter_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reservasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_booking` VARCHAR(32) NOT NULL UNIQUE,
  `pasien_id` INT NOT NULL,
  `dokter_id` INT NOT NULL,
  `jadwal_id` INT NOT NULL,
  `layanan` VARCHAR(80) NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam_slot` VARCHAR(32) NOT NULL,
  `keluhan` TEXT NOT NULL,
  `status` VARCHAR(24) NOT NULL DEFAULT 'Terjadwal',
  `sumber` VARCHAR(24) NOT NULL DEFAULT 'Online',
  `created_at` DATETIME NOT NULL,
  CONSTRAINT `fk_reservasi_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pengguna`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservasi_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reservasi_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal_dokter`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `antrean` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reservasi_id` INT NOT NULL UNIQUE,
  `nomor_antrean` VARCHAR(16) NOT NULL,
  `urutan` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` VARCHAR(24) NOT NULL DEFAULT 'Terjadwal',
  `waktu_checkin` DATETIME NULL,
  `updated_at` DATETIME NOT NULL,
  CONSTRAINT `fk_antrean_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pemeriksaan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reservasi_id` INT NOT NULL UNIQUE,
  `dokter_id` INT NOT NULL,
  `pasien_id` INT NOT NULL,
  `tekanan_darah` VARCHAR(32) NOT NULL DEFAULT '120/80 mmHg',
  `suhu_tubuh` VARCHAR(32) NOT NULL DEFAULT '36.6 C',
  `diagnosa` TEXT NOT NULL,
  `tindakan` TEXT NOT NULL,
  `resep` TEXT NOT NULL,
  `catatan` TEXT NOT NULL,
  `tanggal_periksa` DATETIME NOT NULL,
  CONSTRAINT `fk_pemeriksaan_reservasi` FOREIGN KEY (`reservasi_id`) REFERENCES `reservasi`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pemeriksaan_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `dokter`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pemeriksaan_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pengguna`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tiket_cs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `no_hp` VARCHAR(32) NOT NULL DEFAULT '',
  `kategori` VARCHAR(80) NOT NULL,
  `pesan` TEXT NOT NULL,
  `status` VARCHAR(24) NOT NULL DEFAULT 'Baru',
  `balasan` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
