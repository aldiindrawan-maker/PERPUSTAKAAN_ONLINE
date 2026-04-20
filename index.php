<?php 
include_once 'functions.php';
$view = isset($_GET['view']) ? $_GET['view'] : 'home';
$active_cats = isset($_GET['categories']) ? $_GET['categories'] : ['Semua'];
$search_query = isset($_GET['q']) ? $_GET['q'] : '';
$categories_list = ['Novel Remaja', 'Teknologi', 'Sejarah', 'Pendidikan SMP', 'Pendidikan SMA', 'Pendidikan SMK'];
$books = getAllBooks($active_cats, $search_query); 

if (isset($_GET['logout'])) { logout(); header('Location: index.php'); exit; }
if (isset($_GET['pinjam'])) {
    if (!isLoggedIn()) { header('Location: login.php'); exit; }
    if (borrowBook($_SESSION['user']['id'], $_GET['pinjam'])) { header('Location: index.php?msg=success#katalog'); }
    else { header('Location: index.php?msg=fail#katalog'); }
    exit;
}

// Handle Contact Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    if (saveContactMessage($name, $email, $subject, $message)) {
        header('Location: index.php?status=message_sent#informasi');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library | Baca Tanpa Batas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0061FF;
            --primary-light: rgba(0, 97, 255, 0.05);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #F8FAFC;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        /* Navbar Refinement */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.2rem 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            padding: 0.8rem 8%;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: 0.3s;
        }

        .navbar.scrolled .nav-logo {
            color: var(--primary);
        }

        .navbar.scrolled .nav-links a {
            color: var(--text-muted);
        }

        .navbar.scrolled .nav-links a.active, .navbar.scrolled .nav-links a:hover {
            color: var(--primary);
        }

        .navbar.scrolled .btn-login {
            color: var(--text-muted);
        }

        .navbar.scrolled .btn-register {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 97, 255, 0.2);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.2s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #fff;
        }

        .nav-auth {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-login {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.6rem 1rem;
        }

        .btn-register {
            background: var(--primary);
            color: #fff;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0, 97, 255, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 97, 255, 0.4);
            filter: brightness(1.1);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,255,255,0.3);
        }

        /* Hero Background Layer */
        .hero-section {
            min-height: 100vh;
            padding: 160px 8% 100px;
            display: flex;
            align-items: center;
            background: #0f172a;
            background-image: 
                linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)),
                url('library_bg.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            text-align: left;
        }

        .hero-content {
            max-width: 650px;
            position: relative;
            z-index: 2;
        }

        .hero-section h1 {
            font-size: 4.5rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 2rem;
            letter-spacing: -2px;
        }

        .hero-section h1 span {
            display: block;
            color: var(--primary);
            text-shadow: 0 0 30px rgba(0, 97, 255, 0.5);
        }

        .hero-section p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.4rem;
            font-weight: 500;
            margin-bottom: 3rem;
            line-height: 1.4;
        }

        .hero-btns {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 100px;
        }

        .btn-main {
            background: var(--primary);
            color: #fff;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            transition: 0.3s;
            box-shadow: 0 10px 30px rgba(0, 97, 255, 0.3);
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 97, 255, 0.4);
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid #e2e8f0;
            padding: 0.8rem 2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        /* Features Section */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 4rem 0;
        }

        .feature-card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
            text-align: left;
            transition: 0.3s;
        }

        .feature-card:hover {
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.5;
        }
    </style>
    <style>
        /* Search Bar Reference Style */
        .search-box-container {
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 0.8rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            margin-top: 2rem;
        }

        .search-inner {
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: stretch;
            overflow: hidden;
            width: 100%;
        }

        .search-field {
            flex: 1;
            padding: 1.2rem 1.5rem;
            border-right: 1px solid #edf2f7;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            text-align: left;
        }

        .search-field label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .search-field input, .search-field select {
            border: none;
            outline: none;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            width: 100%;
            background: transparent;
        }

        .btn-search-main {
            background: var(--primary);
            color: white;
            width: 80px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .btn-search-main:hover { background: #0056e0; }

        /* Chat Bot Styles */
        .chat-bot-launcher {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,97,255,0.3);
            z-index: 2000;
            transition: 0.3s;
        }

        .chat-bot-launcher:hover { transform: scale(1.1); }

        .chat-window {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            z-index: 2000;
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .chat-header {
            background: var(--primary);
            color: white;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .chat-header img { width: 40px; height: 40px; border-radius: 50%; }

        .chat-messages {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            background: #f8fafc;
        }

        .msg {
            max-width: 80%;
            padding: 0.8rem 1rem;
            border-radius: 15px;
            font-size: 0.9rem;
        }

        .msg-bot { background: white; color: var(--text-dark); border-bottom-left-radius: 2px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .msg-user { background: var(--primary); color: white; align-self: flex-end; border-bottom-right-radius: 2px; }

        .chat-input {
            padding: 1rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            gap: 0.5rem;
        }

        .chat-input input {
            flex: 1;
            border: 1px solid #e2e8f0;
            padding: 0.8rem 1rem;
            border-radius: 50px;
            outline: none;
            font-size: 0.9rem;
        }

        .chat-input button {
            background: var(--primary);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 120px 5% 60px;
                text-align: center;
                background-position: center bottom;
                background-size: 80% auto, cover;
                min-height: auto;
            }
            .hero-content { max-width: 100%; }
            .hero-section h1 { font-size: 2.8rem; letter-spacing: -1px; }
            .hero-section p { font-size: 1.15rem; margin-bottom: 2rem; }
            .hero-btns { flex-direction: column; gap: 1rem; margin-bottom: 60px; align-items: stretch; }
            .btn-main, .btn-outline { justify-content: center; }
            .search-inner { flex-direction: row; }
            .nav-auth, .nav-links { display: none; }
            .chat-window { width: calc(100% - 60px); }
            .search-box-container { margin-top: 1rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar" id="mainNav">
        <a href="index.php" class="nav-logo">
            <i class="fas fa-robot"></i> E-Perpus SMKS SITI BANUN
        </a>

        <ul class="nav-links">
            <li><a href="index.php" class="<?= $view == 'home' ? 'active' : '' ?>">Beranda</a></li>
            <li><a href="?view=katalog" class="<?= $view == 'katalog' ? 'active' : '' ?>">Katalog</a></li>
            <li><a href="?view=berita" class="<?= $view == 'berita' ? 'active' : '' ?>">Informasi</a></li>
            <li><a href="?view=kontak" class="<?= $view == 'kontak' ? 'active' : '' ?>">Kontak</a></li>
        </ul>

        <div class="nav-auth">
            <?php if(isLoggedIn()): ?>
                <span style="font-size: 0.9rem; color: var(--text-muted);">Halo, <b><?= $_SESSION['user']['full_name'] ?></b></span>
                <a href="<?= $_SESSION['user']['role'] ?>.php" class="btn-register">Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <?php if($view == 'home'): ?>
        <section class="hero-section">
            <div class="hero-content">
                <h1>Selamat datang di <span>E-Perpus SMKS SITI BANUN</span></h1>
                <p>Cari buku favoritmu disini</p>
                
                <div class="hero-btns">
                    <a href="login.php" class="btn-main"><i class="fas fa-sign-in-alt"></i> Masuk ke Sistem</a>
                    <a href="register.php" class="btn-outline" style="border-radius: 50px; padding: 1rem 2.5rem; background: var(--primary); border: 1px solid var(--primary); color: #ffffff; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 0.8rem; transition: 0.3s; box-shadow: 0 10px 30px rgba(223, 223, 223, 0.97);"><i class="fas fa-user-plus"></i> Daftar Sebagai Member</a>
                </div>

                <div class="search-box-container">
                    <form action="index.php" method="GET" class="search-inner">
                        <input type="hidden" name="view" value="katalog">
                        <input type="text" name="q" placeholder="Cari buku..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 1.5rem; width: 100%; font-size: 1.1rem; border: none; outline: none; background: transparent;">
                        <button type="submit" style="width: 80px; background: var(--primary); border: none; color: white; border-radius: 5px; margin: 5px; cursor: pointer; font-size: 1.2rem;">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div style="position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%); color: rgba(255,255,255,0.5); font-size: 1.8rem; font-weight: 700; z-index: 2; width: 100%; text-align: center; letter-spacing: 1px;">
                Sebuah website perpustakaan yang siap membantu
            </div>
        </section>

        <!-- Homepage Content Integrations -->
        <div style="padding: 0 8%;">
            <?php include 'katalog.php'; ?>
        </div>

        <section style="padding: 4rem 8%; background: white;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2 style="font-size: 1.8rem; font-weight: 700;">Fitur Unggulan</h2>
                <p style="color: var(--text-muted);">Semua yang Anda butuhkan untuk mengelola perpustakaan modern</p>
            </div>
                
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #eff6ff; color: #3b82f6;"><i class="fas fa-book"></i></div>
                    <h3>Katalog Digital</h3>
                    <p>Jelajahi koleksi buku dengan mudah menggunakan fitur pencarian dan filter yang canggih.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: #ecfdf5; color: #10b981;"><i class="fas fa-shopping-basket"></i></div>
                    <h3>Peminjaman Otomatis</h3>
                    <p>Sistem peminjaman dengan durasi 7 hari, perpanjangan otomatis, dan perhitungan denda.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: #fdf2f8; color: #ec4899;"><i class="fas fa-chart-bar"></i></div>
                    <h3>Dashboard Analitik</h3>
                    <p>Pantau statistik perpustakaan dengan dashboard admin yang lengkap dan real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: #fef2f2; color: #ef4444;"><i class="fas fa-wallet"></i></div>
                    <h3>Manajemen Denda</h3>
                    <p>Sistem perhitungan denda otomatis untuk buku yang terlambat dikembalikan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: #fffbeb; color: #f59e0b;"><i class="fas fa-user-circle"></i></div>
                    <h3>Profil Member</h3>
                    <p>Member dapat melihat riwayat peminjaman dan status denda secara mandiri.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" style="background: #f5f3ff; color: #8b5cf6;"><i class="fas fa-shield-alt"></i></div>
                    <h3>Keamanan Data</h3>
                    <p>Sistem autentikasi yang aman dengan pembagian role admin dan member.</p>
                </div>
            </div>

            <!-- Premium Statistics Cards -->
            <div style="margin-top: 6rem; display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">
                <!-- Card 1 -->
                <div style="background: linear-gradient(135deg, #0061FF 0%, #004ecc 100%); padding: 2.5rem 1.5rem; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,97,255,0.15); text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.8rem; color: white; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;"><?php echo $stats['total_books']; ?></h3>
                    <p style="color: rgba(255,255,255,0.8); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Total Koleksi</p>
                </div>
                
                <!-- Card 2 -->
                <div style="background: white; padding: 2.5rem 1.5rem; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(0,97,255,0.03); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.8rem; color: var(--primary); margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;">5K+</h3>
                    <p style="color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Anggota Aktif</p>
                </div>

                <!-- Card 3 -->
                <div style="background: linear-gradient(135deg, #004ecc 0%, #003399 100%); padding: 2.5rem 1.5rem; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,51,153,0.15); text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; bottom: -20px; left: -20px; width: 80px; height: 80px; background: rgba(255,255,255,0.08); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.8rem; color: white; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;">3</h3>
                    <p style="color: rgba(255,255,255,0.8); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Buku Terpinjam</p>
                </div>

                <!-- Card 4 -->
                <div style="background: white; padding: 2.5rem 1.5rem; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; bottom: -20px; left: -20px; width: 80px; height: 80px; background: rgba(34,197,94,0.03); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.8rem; color: #22c55e; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;">24/7</h3>
                    <p style="color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Akses Digital</p>
                </div>
            </div>
        </section>

        <?php include 'berita.php'; ?>
        <?php include 'kontak.php'; ?>

    <?php elseif($view == 'katalog'): ?>
        <div style="padding-top: 80px; min-height: 80vh;">
            <?php include 'katalog.php'; ?>
        </div>
    <?php elseif($view == 'berita'): ?>
        <div style="padding-top: 80px; min-height: 80vh;">
            <?php include 'berita.php'; ?>
        </div>
    <?php elseif($view == 'kontak'): ?>
        <div style="padding-top: 80px; min-height: 80vh;">
            <?php include 'informasi.php'; ?>
            <?php include 'kontak.php'; ?>
        </div>
    <?php endif; ?>

    <?php include 'footer.php'; ?>

    <!-- Chat Bot UI -->
    <div class="chat-bot-launcher" onclick="toggleChat()">
        <i class="fas fa-robot"></i>
    </div>

    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <img src="https://ui-avatars.com/api/?name=LibBot&background=0061FF&color=fff" alt="Bot">
            <div>
                <h4 style="margin:0; font-size: 1rem;">LibBot Assistant</h4>
                <small style="opacity: 0.8;">Online • Siap membantu</small>
            </div>
            <button onclick="toggleChat()" style="margin-left: auto; background: none; border: none; color: white; cursor: pointer; font-size: 1.2rem;">&times;</button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="msg msg-bot">Halo! Saya LibBot. Ada yang bisa saya bantu terkait perpustakaan hari ini?</div>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Ketik pesan..." onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script>
        const nav = document.getElementById('mainNav');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        function toggleChat() {
            const chat = document.getElementById('chatWindow');
            chat.style.display = chat.style.display === 'flex' ? 'none' : 'flex';
        }

        function sendMessage() {
            const input = document.getElementById('chatInput');
            const container = document.getElementById('chatMessages');
            const text = input.value.trim();
            if (!text) return;

            // User message
            const userMsg = document.createElement('div');
            userMsg.className = 'msg msg-user';
            userMsg.textContent = text;
            container.appendChild(userMsg);
            input.value = '';

            // Bot response (Simulated)
            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'msg msg-bot';
                let reply = "Hallo Selamat Datang Di Sistem Perpustakaan Sekolah.";
                
                const lowerText = text.toLowerCase();
                if(lowerText.includes('pinjam')) reply = "Untuk meminjam buku, pastikan Anda sudah login lalu klik tombol pada katalog buku kami.";
                else if(lowerText.includes('katalog')) reply = "Anda bisa melihat koleksi lengkap kami di tab 'Katalog'.";
                else if(lowerText.includes('halo') || lowerText.includes('hi')) reply = "Halo! Senang bisa menyapa Anda. Ada yang bisa saya bantu?";
                
                // Add contact info
                reply += "\n\n📱 Info Lebih Lanjut:\nHubungi admin di perpustakaan. Hp: 08123456789";

                botMsg.textContent = reply;
                botMsg.style.whiteSpace = "pre-line";
                container.appendChild(botMsg);
                container.scrollTop = container.scrollHeight;
            }, 800);

            container.scrollTop = container.scrollHeight;
        }
    </script>
</body>
</html>
