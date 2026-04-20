-- Skema Database Perpustakaan
CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    stock INT DEFAULT 0,
    cover VARCHAR(255) DEFAULT 'img/book1.png'
);

CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    member_id INT,
    loan_date DATETIME,
    due_date DATE,
    status ENUM('pinjam', 'kembali', 'terlambat') DEFAULT 'pinjam'
);

-- Tambah Akun Admin Default (Password: admin123)
INSERT IGNORE INTO users (username, password, full_name, role) 
VALUES ('admin', 'admin123', 'Administrator', 'admin');

-- Tambah Data Buku Awal
INSERT IGNORE INTO books (id, title, author, category, stock, cover) VALUES 
(1, 'Masa Depan AI', 'Dr. Alan Smith', 'Teknologi', 15, 'https://images.unsplash.com/photo-1675271591211-126ad94e495d?auto=format&fit=crop&q=80&w=400'),
(2, 'Rembulan Tenggelam', 'Tere Liye', 'Fiksi', 8, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400'),
(3, 'Nusantara Ghaib', 'R.A. Kartini', 'Sejarah', 5, 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&q=80&w=400'),
-- Buku SMP
(4, 'Matematika Kelas VII', 'KEMENDIKBUD', 'Pendidikan SMP', 25, 'https://images.unsplash.com/photo-1632571401005-458e9d244591?auto=format&fit=crop&q=80&w=400'),
(5, 'IPA Terpadu Kelas VIII', 'Tim Abdi Guru', 'Pendidikan SMP', 20, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80&w=400'),
(6, 'Bahasa Indonesia Kelas IX', 'KEMENDIKBUD', 'Pendidikan SMP', 18, 'https://images.unsplash.com/photo-145651308051a-7bf3a2f3069c?auto=format&fit=crop&q=80&w=400'),
-- Buku SMA
(7, 'Fisika Kelas XI', 'Marthen Kanginan', 'Pendidikan SMA', 15, 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&q=80&w=400'),
(8, 'Biologi Kelas XII', 'Irnaningtyas', 'Pendidikan SMA', 12, 'https://images.unsplash.com/photo-1530210124550-912dc1381cb8?auto=format&fit=crop&q=80&w=400'),
(9, 'Sejarah Indonesia Kelas X', 'KEMENDIKBUD', 'Pendidikan SMA', 22, 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&q=80&w=400'),
-- Buku SMK
(10, 'Dasar Otomotif SMK', 'Z. Furqon', 'Pendidikan SMK', 10, 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&q=80&w=400'),
(11, 'Akuntansi Dasar SMK', 'Dwi Harti', 'Pendidikan SMK', 15, 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&q=80&w=400'),
(12, 'Teknik Komputer Jaringan', 'Andi Novel', 'Pendidikan SMK', 14, 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=400'),
-- Novel Remaja
(13, 'Dilan 1990', 'Pidi Baiq', 'Novel Remaja', 12, 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=400'),
(14, 'Perahu Kertas', 'Dee Lestari', 'Novel Remaja', 7, 'https://images.unsplash.com/photo-1531050171651-618014ef6006?auto=format&fit=crop&q=80&w=400'),
(15, 'Mariposa', 'Luluk HF', 'Novel Remaja', 10, 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&q=80&w=400'),
(16, 'Laskar Pelangi', 'Andrea Hirata', 'Novel Remaja', 15, 'https://images.unsplash.com/photo-1524578271613-d550eabc6de5?auto=format&fit=crop&q=80&w=400');

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    excerpt TEXT,
    content TEXT,
    image VARCHAR(255),
    category ENUM('Kegiatan', 'Suasana', 'Koleksi Baru', 'Pengumuman') DEFAULT 'Kegiatan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO news (id, title, excerpt, content, image, category) VALUES
(1, 'Gedung Perpustakaan Modern Resmi Dibuka', 'Fasilitas baru dengan desain kontemporer dan area baca yang lebih luas kini hadir untuk masyarakat.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Gedung baru ini mengusung konsep ramah lingkungan dengan pencahayaan alami yang maksimal.', 'img/news_main.png', 'Suasana'),
(2, 'Seminar Literasi Digital: Menavigasi Era AI', 'Diskusi mendalam bersama pakar teknologi tentang peran kecerdasan buatan dalam dunia literasi.', 'Seminar ini bertujuan untuk memberikan pemahaman kepada generasi muda tentang cara memanfaatkan AI secara bijak dalam proses belajar dan berkarya.', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=400', 'Kegiatan'),
(3, 'Bedah Buku: Sastra Klasik Nusantara', 'Menelusuri jejak sejarah dan nilai-nilai luhur dalam karya-karya sastrawan melegenda.', 'Acara mingguan di sudut baca yang nyaman, membahas makna tersembunyi dalam karya Pramoedya Ananta Toer.', 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400', 'Kegiatan'),
(4, 'Koleksi Terbaru: Ensiklopedia Sains Modern', 'Lebih dari 100 judul buku sains baru kini telah tersedia di rak koleksi lantai 2.', 'Kami terus memperbarui koleksi kami untuk memastikan pengunjung mendapatkan akses ke informasi terbaru dan paling relevan.', 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80&w=400', 'Koleksi Baru'),
(5, 'Pengumuman: Perubahan Jam Operasional Ramadhan', 'Menjelang bulan suci Ramadhan, perpustakaan akan menyesuaikan jadwal layanan pengunjung.', 'Layanan akan dibuka mulai pukul 09.00 hingga 16.00 WIB. Mohon diperhatikan untuk kelancaran peminjaman dan pengembalian buku.', 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&q=80&w=400', 'Pengumuman');
