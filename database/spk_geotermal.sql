-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 25 Apr 2026 pada 06.55
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_geotermal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alternatif_lokasi`
--

CREATE TABLE `alternatif_lokasi` (
  `id` int(11) NOT NULL,
  `nama_lokasi` varchar(150) NOT NULL,
  `status_lahan_teks` varchar(100) NOT NULL,
  `c1` decimal(10,2) NOT NULL,
  `c2` decimal(10,2) NOT NULL,
  `c3` decimal(10,2) NOT NULL,
  `c4` decimal(10,2) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `geojson_data` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alternatif_lokasi`
--

INSERT INTO `alternatif_lokasi` (`id`, `nama_lokasi`, `status_lahan_teks`, `c1`, `c2`, `c3`, `c4`, `latitude`, `longitude`, `created_at`, `geojson_data`) VALUES
(1, 'PLTP Ulumbu, Manggarai', 'Area Penggunaan Lain (APL)', 50.00, 95.00, 240.00, 18.50, -8.70830000, 120.44690000, '2026-04-23 13:36:28', NULL),
(2, 'PLTP Mataloko, Ngada', 'Taman Wisata Alam (TWA)', 22.50, 85.00, 200.00, 10.00, -8.83330000, 121.05000000, '2026-04-23 13:36:28', NULL),
(3, 'PLTP Sokoria, Ende', 'Area Penggunaan Lain (APL)', 30.00, 90.00, 230.00, 15.00, -8.76670000, 121.78330000, '2026-04-23 13:36:28', NULL),
(4, 'Prospek Wae Pesi, Manggarai', 'Kawasan Cagar Alam (Veto)', 15.00, 70.00, 180.00, 5.00, -8.50000000, 120.45000000, '2026-04-23 13:36:28', NULL),
(5, 'Prospek Atadei, Lembata', 'Area Penggunaan Lain (APL)', 10.00, 80.00, 190.00, 8.00, -8.35000000, 123.51670000, '2026-04-23 13:36:28', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `tipe` enum('benefit','cost') NOT NULL DEFAULT 'benefit',
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id`, `kode_kriteria`, `nama_kriteria`, `tipe`, `is_active`) VALUES
(1, 'C1', 'Kapasitas Potensi Terduga (MWe)', 'benefit', 1),
(2, 'C2', 'Manifestasi Suhu Permukaan (°C)', 'benefit', 1),
(3, 'C3', 'Estimasi Suhu Reservoir (°C)', 'benefit', 1),
(4, 'C4', 'Luas Area Delineasi Prospek (km²)', 'benefit', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `aksi` text NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `username`, `aksi`, `ip_address`, `waktu`) VALUES
(1, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:42:21'),
(2, 'analis', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:42:57'),
(3, 'direktur', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:43:35'),
(4, 'direktur', 'Otorisasi Ditolak: Kredensial tidak valid (Percobaan 1)', '127.0.0.1 (Localhost)', '2026-04-23 13:46:38'),
(5, 'direktur', 'Otorisasi Ditolak: Kredensial tidak valid (Percobaan 2)', '127.0.0.1 (Localhost)', '2026-04-23 13:46:43'),
(6, 'direktur', 'Otorisasi Ditolak: Kredensial tidak valid (Percobaan 3)', '127.0.0.1 (Localhost)', '2026-04-23 13:46:49'),
(7, 'direktur', 'Otorisasi Ditolak: Kredensial tidak valid (Percobaan 1)', '127.0.0.1 (Localhost)', '2026-04-23 13:48:37'),
(8, 'direktur', 'Otorisasi Ditolak: Kredensial tidak valid (Percobaan 2)', '127.0.0.1 (Localhost)', '2026-04-23 13:50:40'),
(9, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:50:46'),
(10, 'admin', 'Menambahkan lokasi baru: Lesugolo', '127.0.0.1', '2026-04-23 13:51:55'),
(11, 'analis', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:52:47'),
(12, 'direktur', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 13:53:07'),
(13, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 14:20:03'),
(14, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 14:48:43'),
(15, 'analis', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 14:50:14'),
(16, 'analis', 'PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik', '127.0.0.1', '2026-04-23 14:50:25'),
(17, 'analis', 'PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik', '127.0.0.1', '2026-04-23 14:51:12'),
(18, 'analis', 'PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik', '127.0.0.1', '2026-04-23 14:52:49'),
(19, 'analis', 'PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik', '127.0.0.1', '2026-04-23 14:53:04'),
(20, 'analis', 'PELANGGARAN AKSES: Mencoba memasuki area Audit Forensik', '127.0.0.1', '2026-04-23 14:53:07'),
(21, 'direktur', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 14:53:18'),
(22, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 15:07:07'),
(23, 'admin', 'Menghapus lokasi geospasial: Lesugolo', '127.0.0.1', '2026-04-23 15:07:37'),
(24, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 15:11:28'),
(25, 'admin', 'Menyimpan Skenario SPK: Simulasi Kuartal 1 NTT', '127.0.0.1', '2026-04-23 15:29:03'),
(26, 'admin', 'Menambahkan lokasi baru: Lesugolo', '127.0.0.1', '2026-04-23 15:34:52'),
(27, 'admin', 'Menyimpan Skenario SPK: Simulasi Kuartal 2 NTT', '127.0.0.1', '2026-04-23 15:36:07'),
(28, 'admin', 'Menyimpan Skenario SPK: simulasi 3', '127.0.0.1', '2026-04-23 15:55:45'),
(29, 'direktur', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 15:58:00'),
(30, 'direktur', 'Menyimpan Skenario SPK: simulasi 4', '127.0.0.1', '2026-04-23 15:58:53'),
(31, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 15:59:57'),
(32, 'admin', 'Menghapus lokasi geospasial: Lesugolo', '127.0.0.1', '2026-04-23 16:03:23'),
(33, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 16:12:38'),
(34, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-23 16:30:28'),
(35, 'admin', 'Menambahkan lokasi baru: Wolo Inlenka', '127.0.0.1', '2026-04-23 16:38:25'),
(36, 'admin', 'Menghapus lokasi geospasial: Wolo Inlenka', '127.0.0.1', '2026-04-23 16:42:23'),
(37, 'admin', 'Menambahkan lokasi baru: Inelika', '127.0.0.1', '2026-04-23 17:03:21'),
(38, 'admin', 'Menyimpan Skenario SPK: simulasi 6', '127.0.0.1', '2026-04-23 17:07:12'),
(39, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 04:04:15'),
(40, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 06:05:22'),
(41, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 10:11:38'),
(42, 'analis', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 10:11:48'),
(43, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 15:22:57'),
(44, 'direktur', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-24 15:47:43'),
(45, 'admin', 'Menyimpan Skenario SPK: 1', '127.0.0.1', '2026-04-25 04:13:24'),
(46, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1 (Localhost)', '2026-04-25 04:21:24'),
(47, 'admin', 'Menghapus lokasi geospasial: Inelika', '127.0.0.1', '2026-04-25 04:45:09'),
(48, 'admin', 'Otorisasi Berhasil: Masuk ke Dasbor Sistem', '127.0.0.1', '2026-04-25 04:51:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_simulasi`
--

CREATE TABLE `riwayat_simulasi` (
  `id` int(11) NOT NULL,
  `nama_skenario` varchar(150) NOT NULL,
  `matrix_ahp` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`matrix_ahp`)),
  `bobot_ahp` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`bobot_ahp`)),
  `cr_value` decimal(10,4) NOT NULL,
  `hasil_ranking` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`hasil_ranking`)),
  `dieksekusi_oleh` varchar(50) NOT NULL,
  `waktu_eksekusi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_simulasi`
--

INSERT INTO `riwayat_simulasi` (`id`, `nama_skenario`, `matrix_ahp`, `bobot_ahp`, `cr_value`, `hasil_ranking`, `dieksekusi_oleh`, `waktu_eksekusi`) VALUES
(1, 'Simulasi Kuartal 1 NTT', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.99999999999999988897769753748434595763683319091796875,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\"},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.7742092800897359960998755923355929553508758544921875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\"},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.643680967886609334271952320705167949199676513671875,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\"},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.495547862575227482384576660479069687426090240478515625,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\"},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\"}]', 'admin', '2026-04-23 15:29:03'),
(2, 'Simulasi Kuartal 2 NTT', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"Lesugolo\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.9403523905801514093383275394444353878498077392578125,\"c1\":\"500.00\",\"c2\":\"200.00\",\"c3\":\"300.00\",\"c4\":\"7.00\",\"latitude\":\"-8.59511100\",\"longitude\":\"121.89855000\"},{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.4030203931085696300584686468937434256076812744140625,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\"},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.35393589939796921139958385538193397223949432373046875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\"},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.297981567023262228222080238992930389940738677978515625,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\"},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.263664945443575771122368678334169089794158935546875,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\"},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\"}]', 'admin', '2026-04-23 15:36:07'),
(3, 'simulasi 3', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"Lesugolo\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.9403523905801514093383275394444353878498077392578125,\"c1\":\"500.00\",\"c2\":\"200.00\",\"c3\":\"300.00\",\"c4\":\"7.00\",\"latitude\":\"-8.59511100\",\"longitude\":\"121.89855000\"},{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.4030203931085696300584686468937434256076812744140625,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\"},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.35393589939796921139958385538193397223949432373046875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\"},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.297981567023262228222080238992930389940738677978515625,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\"},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.263664945443575771122368678334169089794158935546875,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\"},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\"}]', 'admin', '2026-04-23 15:55:45'),
(4, 'simulasi 4', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"Lesugolo\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.9403523905801514093383275394444353878498077392578125,\"c1\":\"500.00\",\"c2\":\"200.00\",\"c3\":\"300.00\",\"c4\":\"7.00\",\"latitude\":\"-8.59511100\",\"longitude\":\"121.89855000\"},{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.4030203931085696300584686468937434256076812744140625,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\"},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.35393589939796921139958385538193397223949432373046875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\"},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.297981567023262228222080238992930389940738677978515625,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\"},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.263664945443575771122368678334169089794158935546875,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\"},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\"}]', 'direktur', '2026-04-23 15:58:53'),
(5, 'simulasi 6', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"Inelika\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.89795223389083977938440739308134652674198150634765625,\"c1\":\"200.00\",\"c2\":\"200.00\",\"c3\":\"200.00\",\"c4\":\"4.00\",\"latitude\":\"-8.71638000\",\"longitude\":\"120.97330000\",\"geojson_data\":\"{\\r\\n  \\\"type\\\": \\\"FeatureCollection\\\",\\r\\n  \\\"features\\\": [\\r\\n    {\\r\\n      \\\"type\\\": \\\"Feature\\\",\\r\\n      \\\"properties\\\": {},\\r\\n      \\\"geometry\\\": {\\r\\n        \\\"coordinates\\\": [\\r\\n          [\\r\\n            [\\r\\n              120.9751576788176,\\r\\n              -8.722100053466264\\r\\n            ],\\r\\n            [\\r\\n              120.9751152658925,\\r\\n              -8.722301754173245\\r\\n            ],\\r\\n            [\\r\\n              120.97513129407963,\\r\\n              -8.722492636556339\\r\\n            ],\\r\\n            [\\r\\n              120.97520053140187,\\r\\n              -8.722650064054648\\r\\n            ],\\r\\n            [\\r\\n              120.97533226766808,\\r\\n              -8.722746524843643\\r\\n            ],\\r\\n            [\\r\\n              120.97551566827212,\\r\\n              -8.722851030792583\\r\\n            ],\\r\\n            [\\r\\n              120.97572982592101,\\r\\n              -8.72283484727113\\r\\n            ],\\r\\n            [\\r\\n              120.97599419274496,\\r\\n              -8.722747571105415\\r\\n            ],\\r\\n            [\\r\\n              120.97621435785402,\\r\\n              -8.72258454352695\\r\\n            ],\\r\\n            [\\r\\n              120.97627721503017,\\r\\n              -8.72236727523294\\r\\n            ],\\r\\n            [\\r\\n              120.97620253543715,\\r\\n              -8.722061583912748\\r\\n            ],\\r\\n            [\\r\\n              120.97600153948207,\\r\\n              -8.72180374975315\\r\\n            ],\\r\\n            [\\r\\n              120.97572422050592,\\r\\n              -8.721746112653847\\r\\n            ],\\r\\n            [\\r\\n              120.97545296841628,\\r\\n              -8.721785544063778\\r\\n            ],\\r\\n            [\\r\\n              120.97524332236492,\\r\\n              -8.72192260434069\\r\\n            ],\\r\\n            [\\r\\n              120.9751576788176,\\r\\n              -8.722100053466264\\r\\n            ]\\r\\n          ]\\r\\n        ],\\r\\n        \\\"type\\\": \\\"Polygon\\\"\\r\\n      }\\r\\n    }\\r\\n  ]\\r\\n}\"},{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.50510577764408426393316631219931878149509429931640625,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\",\"geojson_data\":null},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.42672829174336868174322034974466077983379364013671875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\",\"geojson_data\":null},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.356266349010945393427363114824402146041393280029296875,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\",\"geojson_data\":null},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.30313835898580510086475214848178438842296600341796875,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\",\"geojson_data\":null},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\",\"geojson_data\":null}]', 'admin', '2026-04-23 17:07:12'),
(6, '1', '[[1,2,3,4],[0.5,1,2,3],[0.333000000000000018207657603852567262947559356689453125,0.5,1,2],[0.25,0.333000000000000018207657603852567262947559356689453125,0.5,1]]', '[0.4658499442071721841074349867994897067546844482421875,0.277155741334355332217143086381838656961917877197265625,0.161039464522194475382121936490875668823719024658203125,0.0959548499362779805377243746988824568688869476318359375]', 0.0110, '[{\"nama_lokasi\":\"Inelika\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.89795223389083977938440739308134652674198150634765625,\"c1\":\"200.00\",\"c2\":\"200.00\",\"c3\":\"200.00\",\"c4\":\"4.00\",\"latitude\":\"-8.71638000\",\"longitude\":\"120.97330000\",\"geojson_data\":\"{\\r\\n  \\\"type\\\": \\\"FeatureCollection\\\",\\r\\n  \\\"features\\\": [\\r\\n    {\\r\\n      \\\"type\\\": \\\"Feature\\\",\\r\\n      \\\"properties\\\": {},\\r\\n      \\\"geometry\\\": {\\r\\n        \\\"coordinates\\\": [\\r\\n          [\\r\\n            [\\r\\n              120.9751576788176,\\r\\n              -8.722100053466264\\r\\n            ],\\r\\n            [\\r\\n              120.9751152658925,\\r\\n              -8.722301754173245\\r\\n            ],\\r\\n            [\\r\\n              120.97513129407963,\\r\\n              -8.722492636556339\\r\\n            ],\\r\\n            [\\r\\n              120.97520053140187,\\r\\n              -8.722650064054648\\r\\n            ],\\r\\n            [\\r\\n              120.97533226766808,\\r\\n              -8.722746524843643\\r\\n            ],\\r\\n            [\\r\\n              120.97551566827212,\\r\\n              -8.722851030792583\\r\\n            ],\\r\\n            [\\r\\n              120.97572982592101,\\r\\n              -8.72283484727113\\r\\n            ],\\r\\n            [\\r\\n              120.97599419274496,\\r\\n              -8.722747571105415\\r\\n            ],\\r\\n            [\\r\\n              120.97621435785402,\\r\\n              -8.72258454352695\\r\\n            ],\\r\\n            [\\r\\n              120.97627721503017,\\r\\n              -8.72236727523294\\r\\n            ],\\r\\n            [\\r\\n              120.97620253543715,\\r\\n              -8.722061583912748\\r\\n            ],\\r\\n            [\\r\\n              120.97600153948207,\\r\\n              -8.72180374975315\\r\\n            ],\\r\\n            [\\r\\n              120.97572422050592,\\r\\n              -8.721746112653847\\r\\n            ],\\r\\n            [\\r\\n              120.97545296841628,\\r\\n              -8.721785544063778\\r\\n            ],\\r\\n            [\\r\\n              120.97524332236492,\\r\\n              -8.72192260434069\\r\\n            ],\\r\\n            [\\r\\n              120.9751576788176,\\r\\n              -8.722100053466264\\r\\n            ]\\r\\n          ]\\r\\n        ],\\r\\n        \\\"type\\\": \\\"Polygon\\\"\\r\\n      }\\r\\n    }\\r\\n  ]\\r\\n}\"},{\"nama_lokasi\":\"PLTP Ulumbu, Manggarai\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.50510577764408426393316631219931878149509429931640625,\"c1\":\"50.00\",\"c2\":\"95.00\",\"c3\":\"240.00\",\"c4\":\"18.50\",\"latitude\":\"-8.70830000\",\"longitude\":\"120.44690000\",\"geojson_data\":null},{\"nama_lokasi\":\"PLTP Sokoria, Ende\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.42672829174336868174322034974466077983379364013671875,\"c1\":\"30.00\",\"c2\":\"90.00\",\"c3\":\"230.00\",\"c4\":\"15.00\",\"latitude\":\"-8.76670000\",\"longitude\":\"121.78330000\",\"geojson_data\":null},{\"nama_lokasi\":\"PLTP Mataloko, Ngada\",\"status_lahan_teks\":\"Taman Wisata Alam (TWA)\",\"skor_akhir\":0.356266349010945393427363114824402146041393280029296875,\"c1\":\"22.50\",\"c2\":\"85.00\",\"c3\":\"200.00\",\"c4\":\"10.00\",\"latitude\":\"-8.83330000\",\"longitude\":\"121.05000000\",\"geojson_data\":null},{\"nama_lokasi\":\"Prospek Atadei, Lembata\",\"status_lahan_teks\":\"Area Penggunaan Lain (APL)\",\"skor_akhir\":0.30313835898580510086475214848178438842296600341796875,\"c1\":\"10.00\",\"c2\":\"80.00\",\"c3\":\"190.00\",\"c4\":\"8.00\",\"latitude\":\"-8.35000000\",\"longitude\":\"123.51670000\",\"geojson_data\":null},{\"nama_lokasi\":\"Prospek Wae Pesi, Manggarai\",\"status_lahan_teks\":\"Kawasan Cagar Alam (Veto)\",\"skor_akhir\":0,\"c1\":\"15.00\",\"c2\":\"70.00\",\"c3\":\"180.00\",\"c4\":\"5.00\",\"latitude\":\"-8.50000000\",\"longitude\":\"120.45000000\",\"geojson_data\":null}]', 'admin', '2026-04-25 04:13:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','analis','eksekutif') NOT NULL DEFAULT 'analis',
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', '$2y$10$SfKfk1dd3gNaPHrKDQ48auRDSo9j/SDReL3F/X.SRCO84.O1wKgW.', 'super_admin', 'Administrator Sistem Pusat', '2026-04-23 13:36:28'),
(2, 'analis', '$2y$10$IurvbyUxs1DBoI1SGf1nIuY4BcViQINNJdQpRPJn8rRoy4UY2mcvG', 'analis', 'Tim Analis Geospasial EBTKE', '2026-04-23 13:36:28'),
(3, 'direktur', '$2y$10$oH.ix6SfU1aQu74wGmbZo.qx/uubYzzorVNpnk6GSsKZOAUwapGnC', 'eksekutif', 'Direktur Jenderal ESDM', '2026-04-23 13:36:28');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alternatif_lokasi`
--
ALTER TABLE `alternatif_lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kriteria` (`kode_kriteria`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_simulasi`
--
ALTER TABLE `riwayat_simulasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alternatif_lokasi`
--
ALTER TABLE `alternatif_lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `riwayat_simulasi`
--
ALTER TABLE `riwayat_simulasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
