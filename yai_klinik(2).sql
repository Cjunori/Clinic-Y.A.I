-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 03:20 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yai_klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_klinik`
--

CREATE TABLE `admin_klinik` (
  `id_admin` int(8) NOT NULL,
  `id_user` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(8) NOT NULL,
  `no_str` varchar(20) DEFAULT NULL,
  `spesialisasi` varchar(16) DEFAULT NULL,
  `id_user` int(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_dokter`
--

CREATE TABLE `jadwal_dokter` (
  `id_jadwal` int(8) NOT NULL,
  `id_dokter` int(8) NOT NULL,
  `id_layanan` int(8) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `kuota` int(8) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `laporan_kunjungan_harian`
-- (See below for the actual view)
--
CREATE TABLE `laporan_kunjungan_harian` (
`tanggal` date
,`id_poli` int(8)
,`nama_poli` varchar(100)
,`id_dokter` int(8)
,`nama_dokter` varchar(255)
,`total_reservasi` bigint(21)
,`total_selesai` decimal(22,0)
);

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(8) NOT NULL,
  `id_poli` int(8) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `id_poli`, `nama_layanan`, `deskripsi`, `aktif`) VALUES
(1, 1, 'Poli Umum & Vaksin', NULL, 1),
(2, 2, 'Penyakit Dalam', NULL, 1),
(3, 3, 'Medical Check Up', NULL, 1),
(4, 4, 'Gigi', NULL, 1),
(5, 5, 'Anak & Imunisasi', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `migration`
--

CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migration`
--

INSERT INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', 1795594206),
('m130524_201442_init', 1795594208),
('m190124_110200_add_verification_token_column_to_user_table', 1795594208);

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `nik` int(16) NOT NULL,
  `alamat` varchar(32) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `no_telp` int(16) DEFAULT NULL,
  `id_user` int(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesan_customer_service`
--

CREATE TABLE `pesan_customer_service` (
  `id_pesan` int(8) NOT NULL,
  `id_tiket` int(8) NOT NULL,
  `id_pengguna` int(8) NOT NULL,
  `pesan` text NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petugas_pendaftaran`
--

CREATE TABLE `petugas_pendaftaran` (
  `id_petugas` int(8) NOT NULL,
  `id_user` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poli`
--

CREATE TABLE `poli` (
  `id_poli` int(8) NOT NULL,
  `nama_poli` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poli`
--

INSERT INTO `poli` (`id_poli`, `nama_poli`, `deskripsi`, `aktif`) VALUES
(1, 'Poli Umum & Vaksin', NULL, 1),
(2, 'Penyakit Dalam', NULL, 1),
(3, 'Medical Check Up', NULL, 1),
(4, 'Gigi', NULL, 1),
(5, 'Anak & Imunisasi', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `id_rekam_medis` int(8) NOT NULL,
  `id_reservasi` int(8) NOT NULL,
  `id_dokter` int(8) NOT NULL,
  `catatan_pemeriksaan` text NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `resep` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diubah_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(8) NOT NULL,
  `kode_antrian` varchar(32) NOT NULL,
  `nomor_antrian` int(8) NOT NULL,
  `nik` int(16) NOT NULL,
  `id_jadwal` int(8) NOT NULL,
  `keluhan` text DEFAULT NULL,
  `jenis_pendaftaran` enum('online','walk_in') NOT NULL DEFAULT 'online',
  `status` enum('terjadwal','menunggu','pemeriksaan','selesai','batal','tidak_hadir') NOT NULL DEFAULT 'terjadwal',
  `waktu_check_in` datetime DEFAULT NULL,
  `waktu_dipanggil` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `dibuat_oleh` int(8) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diubah_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tiket_customer_service`
--

CREATE TABLE `tiket_customer_service` (
  `id_tiket` int(8) NOT NULL,
  `kode_tiket` varchar(32) NOT NULL,
  `nik` int(16) NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `subjek` varchar(180) DEFAULT NULL,
  `status` enum('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  `ditangani_oleh` int(8) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diubah_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `waktu_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(8) NOT NULL,
  `username` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `verification_token` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas','pasien','dokter') NOT NULL DEFAULT 'pasien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `auth_key`, `password_hash`, `password_reset_token`, `email`, `status`, `created_at`, `updated_at`, `verification_token`, `role`) VALUES
(1, 'Jane', 'pUaNh7s7dwoRws8dVK4wpBKEK4NbgVXy', '$2y$13$U2aQCahTJrj9pIMDMg.7.erIPJ609/GIJSQ5zvqKLdYArw29wojz2', NULL, 'casandra.jnjf@gmail.com', 10, 1795594503, 1795594503, 'Lcnn36FoFnf-fDY5-w5J6NeVhh6OEsGl_1795594503', 'petugas');

-- --------------------------------------------------------

--
-- Structure for view `laporan_kunjungan_harian`
--
DROP TABLE IF EXISTS `laporan_kunjungan_harian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `laporan_kunjungan_harian`  AS SELECT `jd`.`tanggal` AS `tanggal`, `p`.`id_poli` AS `id_poli`, `p`.`nama_poli` AS `nama_poli`, `d`.`id_dokter` AS `id_dokter`, `pg`.`username` AS `nama_dokter`, count(`r`.`id_reservasi`) AS `total_reservasi`, coalesce(sum(case when `r`.`status` = 'selesai' then 1 else 0 end),0) AS `total_selesai` FROM (((((`jadwal_dokter` `jd` join `dokter` `d` on(`d`.`id_dokter` = `jd`.`id_dokter`)) join `user` `pg` on(`pg`.`id` = `d`.`id_user`)) join `layanan` `l` on(`l`.`id_layanan` = `jd`.`id_layanan`)) join `poli` `p` on(`p`.`id_poli` = `l`.`id_poli`)) left join `reservasi` `r` on(`r`.`id_jadwal` = `jd`.`id_jadwal`)) GROUP BY `jd`.`tanggal`, `p`.`id_poli`, `p`.`nama_poli`, `d`.`id_dokter`, `pg`.`username` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_klinik`
--
ALTER TABLE `admin_klinik`
  ADD PRIMARY KEY (`id_admin`),
  ADD KEY `fk_admin` (`id_user`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`),
  ADD KEY `fk_dokter` (`id_user`);

--
-- Indexes for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `fk_jadwal_dokter` (`id_dokter`),
  ADD KEY `fk_jadwal_layanan` (`id_layanan`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`),
  ADD KEY `fk_layanan_poli` (`id_poli`);

--
-- Indexes for table `migration`
--
ALTER TABLE `migration`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `fk_pasien` (`id_user`);

--
-- Indexes for table `pesan_customer_service`
--
ALTER TABLE `pesan_customer_service`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `fk_pesan_pengguna` (`id_pengguna`),
  ADD KEY `fk_pesan_tiket` (`id_tiket`);

--
-- Indexes for table `petugas_pendaftaran`
--
ALTER TABLE `petugas_pendaftaran`
  ADD PRIMARY KEY (`id_petugas`),
  ADD KEY `fk_petugas_user` (`id_user`);

--
-- Indexes for table `poli`
--
ALTER TABLE `poli`
  ADD PRIMARY KEY (`id_poli`);

--
-- Indexes for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id_rekam_medis`),
  ADD KEY `fk_rekam_medis_reservasi` (`id_reservasi`),
  ADD KEY `fk_rekam_medis_dokter` (`id_dokter`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `fk_reservasi_jadwal` (`id_jadwal`),
  ADD KEY `fk_reservasi_pasien` (`nik`),
  ADD KEY `fk_reservasi_pembuat` (`dibuat_oleh`);

--
-- Indexes for table `tiket_customer_service`
--
ALTER TABLE `tiket_customer_service`
  ADD PRIMARY KEY (`id_tiket`),
  ADD KEY `fk_tiket_pasien` (`nik`),
  ADD KEY `fk_tiket_petugas` (`ditangani_oleh`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `password_reset_token` (`password_reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_klinik`
--
ALTER TABLE `admin_klinik`
  MODIFY `id_admin` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  MODIFY `id_jadwal` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesan_customer_service`
--
ALTER TABLE `pesan_customer_service`
  MODIFY `id_pesan` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `petugas_pendaftaran`
--
ALTER TABLE `petugas_pendaftaran`
  MODIFY `id_petugas` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `poli`
--
ALTER TABLE `poli`
  MODIFY `id_poli` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `id_rekam_medis` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tiket_customer_service`
--
ALTER TABLE `tiket_customer_service`
  MODIFY `id_tiket` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_klinik`
--
ALTER TABLE `admin_klinik`
  ADD CONSTRAINT `fk_admin` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `dokter`
--
ALTER TABLE `dokter`
  ADD CONSTRAINT `fk_dokter` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `jadwal_dokter`
--
ALTER TABLE `jadwal_dokter`
  ADD CONSTRAINT `fk_jadwal_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`),
  ADD CONSTRAINT `fk_jadwal_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`);

--
-- Constraints for table `layanan`
--
ALTER TABLE `layanan`
  ADD CONSTRAINT `fk_layanan_poli` FOREIGN KEY (`id_poli`) REFERENCES `poli` (`id_poli`);

--
-- Constraints for table `pasien`
--
ALTER TABLE `pasien`
  ADD CONSTRAINT `fk_pasien` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `pesan_customer_service`
--
ALTER TABLE `pesan_customer_service`
  ADD CONSTRAINT `fk_pesan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `user` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesan_tiket` FOREIGN KEY (`id_tiket`) REFERENCES `tiket_customer_service` (`id_tiket`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `petugas_pendaftaran`
--
ALTER TABLE `petugas_pendaftaran`
  ADD CONSTRAINT `fk_petugas_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD CONSTRAINT `fk_rekam_medis_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`),
  ADD CONSTRAINT `fk_rekam_medis_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`);

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_dokter` (`id_jadwal`),
  ADD CONSTRAINT `fk_reservasi_pasien` FOREIGN KEY (`nik`) REFERENCES `pasien` (`nik`),
  ADD CONSTRAINT `fk_reservasi_pembuat` FOREIGN KEY (`dibuat_oleh`) REFERENCES `user` (`id`);

--
-- Constraints for table `tiket_customer_service`
--
ALTER TABLE `tiket_customer_service`
  ADD CONSTRAINT `fk_tiket_pasien` FOREIGN KEY (`nik`) REFERENCES `pasien` (`nik`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tiket_petugas` FOREIGN KEY (`ditangani_oleh`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
