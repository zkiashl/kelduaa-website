-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Des 2026 pada 06.10
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `todolist`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kolaborasi`
--

CREATE TABLE `kolaborasi` (
  `id` int(11) NOT NULL,
  `todo_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pengundang_id` int(11) NOT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kolaborasi`
--

INSERT INTO `kolaborasi` (`id`, `todo_id`, `user_id`, `pengundang_id`, `status`, `created_at`) VALUES
(1, 9, 2, 1, 'pending', '2026-12-22 04:34:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `todos`
--

CREATE TABLE `todos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time DEFAULT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `kategori` varchar(20) NOT NULL DEFAULT 'Lainnya',
  `selesai` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `todos`
--

INSERT INTO `todos` (`id`, `user_id`, `hari`, `tanggal`, `jam_mulai`, `jam_selesai`, `kegiatan`, `lokasi`, `kategori`, `selesai`, `created_at`) VALUES
(1, 1, 'Senin', '2026-11-09', '08:00:00', '10:00:00', 'Kuliah Pemrograman Web', 'Kampus Paramadina', 'Lainnya', 0, '2026-12-10 16:05:23'),
(2, 1, 'Selasa', '2026-11-10', '13:00:00', '15:00:00', 'Rapat Himpunan Mahasiswa (HMTI)', 'Ruang Organisasi', 'Lainnya', 0, '2026-12-10 16:05:23'),
(3, 1, 'Rabu', '2026-11-11', '10:00:00', '12:00:00', 'Kerjakan Tugas Proyek PHP', 'Perpustakaan / Rumah', 'Lainnya', 0, '2026-12-10 16:05:23'),
(4, 1, 'Kamis', '2026-11-12', '15:30:00', '17:30:00', 'Diskusi Kelompok Website', 'Kafe Lokal Cikarang', 'Lainnya', 0, '2026-12-10 16:05:23'),
(5, 1, 'Jumat', '2026-11-13', '09:00:00', '11:00:00', 'Bimbingan Dosen', 'Ruang Dosen', 'Lainnya', 0, '2026-12-10 16:05:23'),
(6, 1, 'Sabtu', '2026-11-14', '08:00:00', NULL, 'Olahraga / Jogging & Refreshing', 'Taman Kota', 'Lainnya', 0, '2026-12-10 16:05:23'),
(7, 1, 'Minggu', '2026-11-15', '19:00:00', NULL, 'Evaluasi & Persiapan Kuliah Minggu Depan', 'Rumah', 'Lainnya', 0, '2026-12-10 16:05:23'),
(9, 1, 'Senin', '2026-02-02', '09:00:00', '12:00:00', 'Sosialisasi', 'Kampus Paramadina Cikarang', 'Organisasi', 0, '2026-12-22 04:34:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('Laki-laki','Perempuan') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `gender`, `tgl_lahir`, `password`, `created_at`) VALUES
(1, 'Adzkia Zafira', 'admin', 'adzkia.zafira@students.paramadina.ac.id', 'Perempuan', '2007-05-11', '$2y$12$aZuzRJmNB9/UrsBy0wjc5u3y6j7OT6oYFnMJogOprlVDJS.ENb97u', '2026-12-10 16:05:23'),
(2, 'hihu', 'hihu', 'hihu@gmail.com', 'Perempuan', '2001-01-01', '$2y$12$.SDp3RyRSjP7Vnih9pUBtOHJ4/4cJUVcODArOq8ba/mtXO0dte916', '2026-12-21 15:56:11');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `kolaborasi`
--
ALTER TABLE `kolaborasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_todo_user` (`todo_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pengundang_id` (`pengundang_id`);

--
-- Indeks untuk tabel `todos`
--
ALTER TABLE `todos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT untuk tabel `kolaborasi`
--
ALTER TABLE `kolaborasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `todos`
--
ALTER TABLE `todos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kolaborasi`
--
ALTER TABLE `kolaborasi`
  ADD CONSTRAINT `kolaborasi_ibfk_1` FOREIGN KEY (`todo_id`) REFERENCES `todos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kolaborasi_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kolaborasi_ibfk_3` FOREIGN KEY (`pengundang_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `todos`
--
ALTER TABLE `todos`
  ADD CONSTRAINT `todos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
