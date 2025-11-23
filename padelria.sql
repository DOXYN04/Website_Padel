-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Nov 2025 pada 10.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `padelria`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `events`
--

INSERT INTO `events` (`id`, `nama_event`, `deskripsi`, `gambar`) VALUES
(1, 'Jakarta Padel Open 2025', 'Turnamen padel terbuka pertama di Jakarta tahun 2025.', 'event1.jpg'),
(2, 'Yogyakarta Padel Series', 'Series bulanan untuk komunitas Padel Yogyakarta.', 'event2.jpg'),
(3, 'TIPSY PADEL 2025 BY TIPSY PADEL  SURABAYA', 'Tipsy Padel adalah acara padel dengan nuansa fun, social, and a bit classy. Tidak hanya berfokus pada kompetisi olahraga, tapi juga pada keseruan, gaya hidup, dan interaksi sosial antar peserta. Dalam acara ini, para pemain menikmati permainan padel sambil bersantai, mendengarkan musik, berbincang, dan terkadang menikmati minuman ringan setelah pertandingan.\r\n\r\nAYO TUNGGU APA LAGI?? DAFTAR DULU GA SIEEH', '1762061497_IMG3.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `tgl_registrasi` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_pembayaran` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `registrations`
--

INSERT INTO `registrations` (`id`, `user_id`, `schedule_id`, `tgl_registrasi`, `status_pembayaran`) VALUES
(5, 7, 8, '2025-11-02 08:25:34', 'completed'),
(6, 7, 6, '2025-11-23 05:11:37', 'pending'),
(7, 7, 3, '2025-11-23 05:13:27', 'completed');

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `harga` int(11) NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `schedules`
--

INSERT INTO `schedules` (`id`, `event_id`, `nama_kategori`, `tanggal`, `harga`, `lokasi`) VALUES
(1, 1, 'Ganda Putra - Pro', '2025-11-15', 500000, 'Padelindo Senayan'),
(2, 1, 'Ganda Putri - Pemula', '2025-11-16', 350000, 'Padelindo Senayan'),
(3, 2, 'Tunggal Putra', '2025-12-01', 200000, 'Padel Club Seturan'),
(6, 3, 'Tunggal Putri', '2025-12-15', 489000, 'Sport Center Surabaya'),
(8, 3, 'Ganda campur', '2025-12-15', 489000, 'Sport Center Surabaya');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `tgl_lahir`, `role`, `created_at`) VALUES
(1, 'Admin X', 'xadmin', '$2y$10$pdcgJ7bJX2baio10mhnNpeuLt6m30JiODZz8llBohemm85cawmxlC', '2000-01-01', 'admin', '2025-10-30 09:05:09'),
(2, 'Admin V', 'vadmin', '$2y$10$B2dVNJni9IEQ0xHWH6.OBu0NIiJ4d7vjFAdoZZ0HppyW3qfS9Ygie', '2000-01-01', 'admin', '2025-10-30 09:05:09'),
(7, 'hotman paris', 'hotmanparis1@gmail.com', '$2y$10$k8jJnhaWujrOocPzQ8LlGuJgK1ZxWMGLyiWPjYmhQmMXtoeY9PKIm', '1999-11-04', 'user', '2025-11-02 06:22:53');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indeks untuk tabel `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
