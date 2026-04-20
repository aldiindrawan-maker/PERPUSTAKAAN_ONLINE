-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Mar 2026 pada 05.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sukses`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`) VALUES
(1, 'admin', 'admin123', 'Administrator'),
(2, 'DAVA', 'DAVA123', 'DAVA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `cover` varchar(255) DEFAULT 'img/book1.png',
  `pdf_file` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `stock`, `cover`, `pdf_file`) VALUES
(1, 'Masa Depan AI', 'Dr. Alan Smith', '12346', 'Teknologi', 15, 'https://images.unsplash.com/photo-1675271591211-126ad94e495d?auto=format&fit=crop&q=80&w=400', ''),
(2, 'Rembulan Tenggelam', 'Tere Liye', '56456', 'Fiksi', 8, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400', ''),
(3, 'Laskar Pelangi', 'Andrea Hirata', '13213', 'Novel Remaja', 15, 'uploads/covers/1772350368_cover.jpg', 'uploads/books/1772350368_book.pdf'),
(4, 'Madilog', 'Tanmalaka', '12345', 'Sejarah', 4, 'uploads/covers/1772351833_cover.jpg', 'uploads/books/1772351833_book.pdf'),
(5, 'Bahasa Indonesia', 'Stevano', '1212', 'PENDIDIKAN', 50, 'uploads/covers/1772434992_cover.jpg', ''),
(6, 'INFORMATIKA', 'STEPEN', '67584', 'SAINS', 15, 'uploads/covers/1772470915_cover.jpg', ''),
(7, 'THE OTHER SIDE', 'WANN', '231221', 'SEJARAH', 0, 'uploads/covers/1772544767_cover.jpg', 'uploads/books/1772544767_book.pdf'),
(8, 'Test Book', 'Test Author', '111', 'Fiksi', 11, 'img/book1.png', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `fines`
--

CREATE TABLE `fines` (
  `id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `days_late` int(11) NOT NULL DEFAULT 0,
  `amount` int(11) NOT NULL DEFAULT 0,
  `status` enum('belum_bayar','lunas') DEFAULT 'belum_bayar',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fines`
--

INSERT INTO `fines` (`id`, `loan_id`, `member_id`, `days_late`, `amount`, `status`, `paid_at`, `created_at`) VALUES
(1, 19, 13, 18, 18000, 'belum_bayar', NULL, '2026-03-05 03:53:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `loan_date` datetime DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','pinjam','kembali','terlambat','ditolak') DEFAULT 'pending'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `book_id`, `member_id`, `loan_date`, `due_date`, `status`) VALUES
(1, 2, 1, '2026-03-01 08:34:41', '2026-03-08', 'kembali'),
(2, 1, 2, '2026-03-01 08:42:17', '2026-03-08', 'kembali'),
(3, 3, 2, '2026-03-01 08:48:40', '2026-03-08', 'kembali'),
(4, 4, 3, '2026-03-02 06:09:47', '2026-03-09', 'kembali'),
(5, 2, 6, '2026-03-02 07:31:59', '2026-03-09', 'kembali'),
(6, 4, 6, '2026-03-02 07:49:53', '2026-03-09', 'kembali'),
(7, 6, 7, '2026-03-02 18:02:37', '2026-03-09', 'kembali'),
(8, 6, 8, '2026-03-03 08:06:33', '2026-03-10', 'kembali'),
(9, 4, 8, '2026-03-03 08:14:19', '2026-03-10', 'kembali'),
(10, 3, 8, '2026-03-03 08:20:36', '2026-03-10', 'kembali'),
(11, 4, 9, '2026-03-03 08:26:06', '2026-03-10', 'kembali'),
(13, 4, 5, '2026-03-03 08:42:20', '2026-03-10', 'kembali'),
(14, 1, 8, '2026-03-03 09:08:24', '2026-03-10', 'kembali'),
(16, 4, 11, '2026-03-03 14:03:01', '2026-03-10', 'kembali'),
(17, 4, 12, '2026-03-03 00:00:00', '2026-03-04', 'pinjam'),
(18, 7, 12, '2026-03-03 15:29:20', '2026-03-10', 'pinjam'),
(19, 8, 13, '2026-02-01 00:00:00', '2026-02-15', 'kembali');

-- --------------------------------------------------------

--
-- Struktur dari tabel `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `members`
--

INSERT INTO `members` (`id`, `username`, `password`, `full_name`, `address`, `phone`) VALUES
(11, 'dav', 'dav', 'dava wilano', NULL, NULL),
(3, 'reva', 'reva', 'reva', NULL, NULL),
(4, 'ALDO', '123', 'ALDO', NULL, NULL),
(5, 'LOY', '123', 'RINA', NULL, NULL),
(6, 'BRO', 'BRO', 'BRO', NULL, NULL),
(7, 'AKU', 'AKU', 'SAMIYANG', NULL, NULL),
(8, 'yu', 'yu', 'yung', NULL, NULL),
(9, 'DI', 'DI', 'dion', NULL, NULL),
(10, 'DEA', 'DEA', 'DEASA', NULL, NULL),
(12, 'VA', '12345', 'GILBERT', NULL, NULL),
(13, 'budi123', '', 'Budi', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'panjul', 'PAJUL@GMAIL.COM', 'PANJUL GANTENG', 'GANTENG BANGET NJUL\r\n', '2026-03-01 08:17:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` enum('Kegiatan','Suasana','Koleksi Baru','Pengumuman') DEFAULT 'Kegiatan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `news`
--

INSERT INTO `news` (`id`, `title`, `excerpt`, `content`, `image`, `category`, `created_at`) VALUES
(1, 'Gedung Perpustakaan Modern Resmi Dibuka', 'Fasilitas baru dengan desain kontemporer dan area baca yang lebih luas kini hadir untuk masyarakat.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Gedung baru ini mengusung konsep ramah lingkungan.', 'img/1772350869_news.jpg', 'Suasana', '2026-03-01 07:29:02'),
(2, 'PERIA TERTAMPAN', 'PERIA TERTAMPAN DI LABUHANBATU', 'Aditya, atau yang akrab dipanggil \"Si Raja\", memulai kariernya sebagai idola sekolah di SMA ternama di Labuhanbatu. Namanya mulai meledak ketika fotonya saat sedang makan Miso di pinggir jalan viral karena tetap terlihat seperti model majalah GQ.\r\n\r\nIa bukan sekadar tampan, tapi juga cerdas. Ia dikenal sebagai inovator \"Skincare Berbasis Ekstrak Sawit\"  yang membuat kulitnya tetap glowing meskipun terkena terik matahari Sumatera Utara yang membara.', 'img/1772545879_news.jpg', 'Pengumuman', '2026-03-03 13:51:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `fines`
--
ALTER TABLE `fines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
