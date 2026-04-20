<?php 
include_once 'functions.php'; 

// Proteksi Halaman Admin
if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['logout'])) logout();


// Handle Tab Persistence
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// Handle Add/Edit
if (isset($_POST['action'])) {
    $current_tab = $_POST['tab'] ?? 'dashboard';
    if ($_POST['action'] == 'save') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $author = $_POST['author'];
        $isbn = $_POST['isbn'];
        $category = $_POST['category'];
        $stock = (int)$_POST['stock'];
        
        // Handle File Uploads
        $cover_path = $_POST['old_cover'] ?: 'img/book1.png';
        $pdf_path = $_POST['old_pdf'] ?: '';

        if (!empty($_FILES['cover']['name'])) {
            $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
            $filename = time() . "_cover." . $ext;
            $target = "uploads/covers/" . $filename;
            if (move_uploaded_file($_FILES['cover']['tmp_name'], $target)) {
                $cover_path = $target;
            }
        }

        if (!empty($_FILES['pdf']['name'])) {
            $ext = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
            $filename = time() . "_book." . $ext;
            $target = "uploads/books/" . $filename;
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target)) {
                $pdf_path = $target;
            }
        }

        $book_data = [
            'id' => $id,
            'title' => $title,
            'author' => $author,
            'isbn' => $isbn,
            'category' => $category,
            'stock' => $stock,
            'cover' => $cover_path,
            'pdf_file' => $pdf_path
        ];
        if (upsertBook($book_data)) {
            header("Location: admin.php?msg=success&type=book&tab=$current_tab");
        } else {
            header("Location: admin.php?msg=error&type=book&tab=$current_tab");
        }
    } elseif ($_POST['action'] == 'delete') {
        if (deleteBook($_POST['id'])) {
            header("Location: admin.php?msg=success&type=delete&tab=$current_tab");
        } else {
            header("Location: admin.php?msg=error&type=delete&tab=$current_tab");
        }
    } elseif ($_POST['action'] == 'return') {
        returnBook($_POST['loan_id']);
        header("Location: admin.php?msg=success&type=return&tab=$current_tab");
    } elseif ($_POST['action'] == 'approve') {
        if (approveLoan($_POST['loan_id'])) {
            header("Location: admin.php?msg=success&type=approve&tab=$current_tab");
        } else {
            header("Location: admin.php?msg=error&type=approve&tab=$current_tab");
        }
    } elseif ($_POST['action'] == 'reject') {
        rejectLoan($_POST['loan_id']);
        header("Location: admin.php?msg=success&type=reject&tab=$current_tab");
    } elseif ($_POST['action'] == 'delete_member') {
        deleteMember($_POST['id']);
        header("Location: admin.php?msg=success&type=member_delete&tab=$current_tab");
    } elseif ($_POST['action'] == 'mark_fine_paid') {
        markFinePaid($_POST['fine_id']);
        header("Location: admin.php?msg=success&type=fine_paid&tab=$current_tab");
    } elseif ($_POST['action'] == 'delete_message') {
        deleteMessage($_POST['id']);
        header("Location: admin.php?msg=success&type=message&tab=$current_tab");
    } elseif ($_POST['action'] == 'save_news') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $excerpt = $_POST['excerpt'];
        $content = $_POST['content'];
        $category = $_POST['category'];
        
        $image_path = $_POST['old_image'] ?: 'img/news_main.png';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = time() . "_news." . $ext;
            $target = "img/" . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = $target;
            }
        }
        
        $news_data = [
            'id' => $id,
            'title' => $title,
            'excerpt' => $excerpt,
            'content' => $content,
            'image' => $image_path,
            'category' => $category
        ];
        if (upsertNews($news_data)) {
            header("Location: admin.php?msg=success&type=news&tab=$current_tab");
        } else {
            header("Location: admin.php?msg=error&type=news&tab=$current_tab");
        }
    } elseif ($_POST['action'] == 'save_member') {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $current_tab = $_POST['tab'] ?? 'anggota';

        if ($id) {
            $query = "UPDATE members SET full_name='$full_name', username='$username' " . ($password ? ", password='$password'" : "") . " WHERE id=$id";
        } else {
            // Cek apakah kolom 'role' benar-benar ada di tabel members
            $check_column = mysqli_query($conn, "SHOW COLUMNS FROM members LIKE 'role'");
            if (mysqli_num_rows($check_column) > 0) {
                $query = "INSERT INTO members (full_name, username, password, role) VALUES ('$full_name', '$username', '$password', 'member')";
            } else {
                $query = "INSERT INTO members (full_name, username, password) VALUES ('$full_name', '$username', '$password')";
            }
        }
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin.php?msg=success&type=member&tab=$current_tab");
        } else {
            // Jika error, kirim pesan error dbi
            $error_msg = urlencode(mysqli_error($conn));
            header("Location: admin.php?msg=error&type=member&error=$error_msg&tab=$current_tab");
        }
        exit;
    } elseif ($_POST['action'] == 'delete_news') {
        deleteNews($_POST['id']);
        header("Location: admin.php?msg=success&type=news_delete&tab=$current_tab");
    }
    exit;
}

// Handle Filtering
$search_query = $_GET['search'] ?? '';
$cat_filter = $_GET['category'] ?? '';
$status_filter = $_GET['status'] ?? '';
$denda_status_filter = $_GET['denda_status'] ?? '';

$books = getAllBooks($cat_filter ? [$cat_filter] : [], $search_query);
$loans = getAllLoans($status_filter, $search_query);
$messages = getAllMessages($search_query);
$news_list = getNews(null, $cat_filter, $search_query);
$members_list = getAllMembers($search_query);
$fines_list = getFines($denda_status_filter, $search_query);
$fine_stats = getFineStats();
$late_loans = getActiveLateLoans();
$stats = getStats();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-Library Nasional</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #0061FF;
            --primary-light: rgba(0, 97, 255, 0.05);
            --bg-body: #F8FAFC;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
        }

        /* Sidebar Reference */
        .sidebar {
            width: 260px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--primary);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 3rem;
            text-decoration: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li { margin-bottom: 0.5rem; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sidebar-menu a.active small {
            color: var(--primary) !important;
            opacity: 0.8;
        }

        /* Main Content Area */
        .admin-main {
            margin-left: 260px;
            padding: 3rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        /* Stats Grid Reference */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-info .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .stat-info .label {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Forms & Modals */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            width: 450px;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; }
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 0.75rem 1rem; 
            border: 1px solid #e2e8f0; 
            border-radius: 8px;
            font-size: 0.9rem;
            color: #1e293b;
        }

        .filter-bar input {
            color: #1e293b !important;
            background: white !important;
        }

        @media print {
            .sidebar, .admin-header, .search-container, .btn-add, .action-btn, .sidebar-menu, aside, .quick-actions, .btn-import, .btn-profile { display: none !important; }
            .admin-main { margin: 0 !important; width: 100% !important; padding: 0 !important; }
            table { border: 1px solid #ddd; border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        }
    </style>
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="index.php" class="logo">
            <i class="fas fa-robot"></i> E-Perpus SMKS SITI BANUN
        </a>
        <ul class="sidebar-menu">
            <li><a href="#" class="<?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>" onclick="showTab('dashboard')"><i class="fas fa-th-large"></i> Dashboard</a></li>
            <li><a href="#" class="<?php echo $active_tab == 'buku' ? 'active' : ''; ?>" onclick="showTab('buku')"><i class="fas fa-book"></i> Buku</a></li>
            <li><a href="#" class="<?php echo $active_tab == 'anggota' ? 'active' : ''; ?>" onclick="showTab('anggota')"><i class="fas fa-users"></i> Anggota</a></li>
            <li>
                <a href="#" class="<?php echo $active_tab == 'peminjaman' ? 'active' : ''; ?>" onclick="showTab('peminjaman')" style="flex-direction: column; align-items: flex-start; gap: 0.25rem;">
                    <span style="display: flex; align-items: center; gap: 1rem;"><i class="fas fa-exchange-alt"></i> Kelola Transaksi</span>
                    <small style="font-size: 0.65rem; color: #64748b; font-weight: 400; padding-left: 2.3rem; display: block;">Mengelola data peminjaman & pengembalian</small>
                </a>
            </li>
            <li><a href="#" class="<?php echo $active_tab == 'denda' ? 'active' : ''; ?>" onclick="showTab('denda')"><i class="fas fa-wallet"></i> Denda</a></li>
            <li><a href="#" class="<?php echo $active_tab == 'berita-admin' ? 'active' : ''; ?>" onclick="showTab('berita-admin')"><i class="fas fa-newspaper"></i> Berita</a></li>
        </ul>
        <div style="margin-top: auto;">
            <a href="?logout=1" style="color: #ef4444; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; font-weight: 500; padding: 0.8rem 1rem;">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div> 
                <h1 style="font-size: 1.5rem; font-weight: 700;">Dashboard Analitik</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Selamat datang kembali, Admin</p>
            </div>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="text-align: right;">
                    <div style="font-weight: 600; font-size: 0.9rem;">Emmanuel Hansen</div>
                    <div style="font-size: 11px; color: var(--text-muted);">Admin Utama</div>
                </div>
                <div style="width: 42px; height: 42px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700;">EH</div>
            </div>
        </header>

        <!-- Dashboard Tab -->
        <div id="dashboard" class="tab-content <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><i class="fas fa-book"></i></div>
                    <div class="stat-info">
                        <div class="value"><?php echo $stats['total_books']; ?></div>
                        <div class="label">Total Buku</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ecfdf5; color: #10b981;"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info">
                        <div class="value"><?php echo $stats['total_members']; ?></div>
                        <div class="label">Anggota Terdaftar</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;"><i class="fas fa-exchange-alt"></i></div>
                    <div class="stat-info">
                        <div class="value"><?php echo $stats['total_loans']; ?></div>
                        <div class="label">Total Peminjaman</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fef2f2; color: #ef4444;"><i class="fas fa-exclamation-circle"></i></div>
                    <div class="stat-info">
                        <div class="value"><?php echo $stats['total_late']; ?></div>
                        <div class="label">Terlambat Kembali</div>
                    </div>
                </div>
            </div>

            <!-- Grafik & Aksi Cepat -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <!-- Grafik Peminjaman -->
                <div style="background: white; padding: 2rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 700;">Tren Peminjaman (7 Hari Terakhir)</h3>
                    <div style="height: 250px;">
                        <canvas id="loanChart"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div style="background: white; padding: 2rem; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: center;">
                    <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 700;">Aksi Cepat</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <button class="btn-primary" onclick="openModal()" style="padding: 0.8rem; border-radius: 8px; border: none; background: var(--primary); color: white; font-weight: 600; cursor: pointer;"><i class="fas fa-plus"></i> Tambah Buku Baru</button>
                        <a href="index.php" class="btn-outline" style="text-decoration: none; padding: 0.8rem; border: 1px solid #e2e8f0; border-radius: 8px; color: var(--text-dark); font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 0.5rem; transition: 0.2s;">
                            <i class="fas fa-external-link-alt"></i> Lihat Katalog
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h3 style="font-size: 1.1rem; font-weight: 700;">Aktivitas Peminjaman Terkini</h3>
                    <a href="#" class="btn-outline" onclick="showTab('peminjaman')">Lihat Semua</a>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>Peminjam</th><th>Buku</th><th>Waktu Pinjam</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($loans as $loan): ?>
                            <tr>
                                <td><div style="font-weight: 600;"><?php echo $loan['member_name']; ?></div></td>
                                <td><?php echo $loan['book_title']; ?></td>
                                <td>
                                    <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('H:i', strtotime($loan['loan_date'])); ?> WIB</div>
                                </td>
                                <td><span class="status-badge status-<?php echo $loan['status']; ?>"><?php echo ucfirst($loan['status']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- Manajemen Buku Tab -->
        <div id="buku" class="tab-content <?php echo $active_tab == 'buku' ? 'active' : ''; ?>">
            <div class="content-card">
                <div class="card-header">
                    <h3 style="font-size: 1.1rem; font-weight: 700;">Manajemen Koleksi Buku</h3>
                    <button class="btn-primary" onclick="openModal()"><i class="fas fa-plus"></i> Tambah Buku</button>
                </div>
                <div class="filter-bar">
                    <form method="GET" style="display: flex; gap: 1rem; width: 100%;">
                        <input type="hidden" name="tab" value="buku">
                        <input type="text" name="search" placeholder="Cari judul, ISBN, pengarang..." style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 6px; width: 300px;" value="<?php echo htmlspecialchars($search_query); ?>">
                        <select name="category" style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                            <option value="">Semua Kategori</option>
                            <option value="Teknologi" <?php echo $cat_filter == 'Teknologi' ? 'selected' : ''; ?>>Teknologi</option>
                            <option value="Fiksi" <?php echo $cat_filter == 'Fiksi' ? 'selected' : ''; ?>>Fiksi</option>
                            <option value="Novel Remaja" <?php echo $cat_filter == 'Novel Remaja' ? 'selected' : ''; ?>>Novel Remaja</option>
                        </select>
                        <button type="submit" class="btn-primary" style="padding: 0.6rem 1rem;"><i class="fas fa-filter"></i></button>
                        <?php if($search_query || $cat_filter): ?>
                            <a href="admin.php?tab=buku" class="btn-outline" style="padding: 0.6rem 1rem;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Sampul</th>
                                <th>Judul Buku</th>
                                <th>ISBN</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($books as $book): ?>
                        <tr>
                            <td><img src="<?php echo $book['cover']; ?>" style="width: 40px; height: 60px; object-fit: cover; border-radius: 4px;" onerror="this.src='https://images.unsplash.com/photo-1543004218-ee14110497f8?q=80&w=400'"></td>
                            <td>
                                <strong><?php echo $book['title']; ?></strong><br>
                                <small style="color: var(--text-muted);"><?php echo $book['author']; ?></small>
                            </td>
                            <td><span style="font-family: monospace; font-size: 0.8rem; color: var(--text-muted);"><?php echo $book['isbn'] ?: '-'; ?></span></td>
                            <td><span style="background: #eff6ff; color: #3b82f6; padding: 0.2rem 0.6rem; border-radius: 4px; font-weight: 600; font-size: 0.7rem;"><?php echo $book['category']; ?></span></td>
                            <td><?php echo $book['stock']; ?></td>
                            <td style="display: flex; gap: 0.5rem;">
                                <button class="action-btn" onclick='editBook(<?php echo json_encode($book); ?>)' title="Edit"><i class="fas fa-edit"></i></button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                                    <input type="hidden" name="tab" value="buku">
                                    <button type="submit" class="action-btn delete" onclick="return confirm('Hapus buku ini?')" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>

        <!-- Anggota Tab -->
        <div id="anggota" class="tab-content <?php echo $active_tab == 'anggota' ? 'active' : ''; ?>">
            <div class="content-card">
                <div class="card-header">
                    <h3 style="font-size: 1.1rem; font-weight: 700;"><i class="fas fa-users" style="color: var(--primary);"></i> Daftar Member Terdaftar</h3>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <button class="btn-primary" onclick="openMemberModal()"><i class="fas fa-plus"></i> Tambah Member</button>
                        <form method="GET" style="display: flex; gap: 0.75rem; align-items: center;">
                            <input type="hidden" name="tab" value="anggota">
                            <input type="text" name="search" placeholder="Cari nama / username..." style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 6px; width: 250px; font-size: 0.9rem;" value="<?php echo htmlspecialchars($search_query); ?>">
                            <button type="submit" class="btn-primary" style="padding: 0.6rem 1rem;"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
                <div style="overflow-x: auto; margin-top: 1.5rem;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($members_list as $m): ?>
                            <tr>
                                <td><strong><?php echo $m['full_name']; ?></strong></td>
                                <td><?php echo $m['username']; ?></td>
                                <td><span class="status-badge" style="background: var(--primary-light); color: var(--primary);"><?php echo strtoupper($m['role'] ?? 'MEMBER'); ?></span></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <button class="action-btn" onclick='editMember(<?php echo json_encode($m); ?>)'><i class="fas fa-edit"></i></button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Hapus member?')">
                                            <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                            <input type="hidden" name="action" value="delete_member">
                                            <input type="hidden" name="tab" value="anggota">
                                            <button type="submit" class="action-btn delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Member -->
        <div id="memberModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
            <div style="background:white; padding:2.5rem; border-radius:16px; width:400px;">
                <h3 id="memberModalTitle">Tambah Member</h3>
                <form method="POST" style="margin-top:1.5rem;">
                    <input type="hidden" name="action" value="save_member">
                    <input type="hidden" name="id" id="memberId">
                    <input type="hidden" name="tab" value="anggota">
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="full_name" id="m_full_name" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" id="m_username" required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak ganti)</label>
                        <input type="password" name="password" id="m_password">
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-top:2rem;">
                        <button type="button" onclick="closeMemberModal()" class="btn-outline" style="padding:0.75rem 1.5rem;">Batal</button>
                        <button type="submit" class="btn-primary" style="padding:0.75rem 1.5rem;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        function openMemberModal() {
            document.getElementById('memberModal').style.display = 'flex';
            document.getElementById('memberModalTitle').innerText = 'Tambah Member';
            document.getElementById('m_full_name').value = '';
            document.getElementById('m_username').value = '';
            document.getElementById('m_password').value = '';
            document.getElementById('memberId').value = '';
        }
        function closeMemberModal() { document.getElementById('memberModal').style.display = 'none'; }
        function editMember(m) {
            openMemberModal();
            document.getElementById('memberModalTitle').innerText = 'Edit Member';
            document.getElementById('memberId').value = m.id;
            document.getElementById('m_full_name').value = m.full_name;
            document.getElementById('m_username').value = m.username;
        }
        </script>
                        <button type="submit" class="btn-primary" style="padding: 0.6rem 1rem;"><i class="fas fa-search"></i></button>
                        <?php if($search_query): ?>
                            <a href="admin.php?tab=anggota" class="btn-outline" style="padding: 0.6rem 1rem;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="overflow-x: auto; margin-top: 1rem;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th style="text-align: center;">Pinjaman Aktif</th>
                                <th style="text-align: center;">Total Pinjaman</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(empty($members_list)): ?>
                            <tr><td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--text-muted);"><i class="fas fa-user-slash" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; opacity: 0.4;"></i>Tidak ada member ditemukan.</td></tr>
                        <?php else: ?>
                            <?php foreach($members_list as $m): ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 0.85rem;">#<?php echo $m['id']; ?></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #eff6ff; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; flex-shrink: 0;">
                                            <?php echo strtoupper(substr($m['full_name'], 0, 1)); ?>
                                        </div>
                                        <strong><?php echo htmlspecialchars($m['full_name']); ?></strong>
                                    </div>
                                </td>
                                <td><span style="font-family: monospace; font-size: 0.85rem; background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 4px;"><?php echo htmlspecialchars($m['username']); ?></span></td>
                                <td style="text-align: center;">
                                    <?php if($m['active_loans'] > 0): ?>
                                        <span style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600;"><?php echo $m['active_loans']; ?> Aktif</span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">–</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; font-weight: 700; color: #3b82f6;"><?php echo $m['total_loans']; ?></td>
                                <td style="text-align: center;">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete_member">
                                        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                        <input type="hidden" name="tab" value="anggota">
                                        <button type="submit" class="action-btn delete" onclick="return confirm('Hapus member &quot;<?php echo htmlspecialchars($m['full_name']); ?>&quot;? Semua data peminjaman terkait juga akan terpengaruh.')" title="Hapus Member">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div style="padding: 1rem 0 0; color: var(--text-muted); font-size: 0.85rem;">
                    Total: <strong><?php echo count($members_list); ?></strong> member terdaftar
                </div>
            </div>
        </div>

        <!-- Denda Tab -->
        <div id="denda" class="tab-content <?php echo $active_tab == 'denda' ? 'active' : ''; ?>">
            <div class="admin-header" style="margin-bottom: 1.5rem;">
                <div>
                    <h1 style="font-size: 1.4rem; font-weight: 700;">Manajemen Denda Keterlambatan</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Tarif: <strong>Rp 1.000</strong> per hari keterlambatan</p>
                </div>
            </div>

            <!-- Kartu Statistik Denda -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 2rem;">
                <div style="background: white; padding: 1.25rem 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #3b82f6;">
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Total Denda</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: #1e40af;">Rp <?php echo number_format($fine_stats['total_amount'], 0, ',', '.'); ?></div>
                </div>
                <div style="background: white; padding: 1.25rem 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #22c55e;">
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Sudah Lunas</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: #15803d;">Rp <?php echo number_format($fine_stats['paid_amount'], 0, ',', '.'); ?></div>
                </div>
                <div style="background: white; padding: 1.25rem 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #ef4444;">
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Belum Dibayar</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: #b91c1c;">Rp <?php echo number_format($fine_stats['unpaid_amount'], 0, ',', '.'); ?></div>
                </div>
                <div style="background: white; padding: 1.25rem 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #f59e0b;">
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Transaksi Denda</div>
                    <div style="font-size: 1.4rem; font-weight: 700; color: #b45309;"><?php echo $fine_stats['total_count']; ?> <span style="font-size: 0.85rem; font-weight: 500;">kasus</span></div>
                </div>
            </div>

            <!-- Denda Berjalan -->
            <?php if(!empty($late_loans)): ?>
            <div class="content-card" style="margin-bottom: 2rem; border: 1px solid #fecaca; border-left: 4px solid #ef4444;">
                <div class="card-header">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #b91c1c;">
                        <i class="fas fa-exclamation-triangle" style="margin-right:0.5rem;"></i>
                        Denda Berjalan &mdash; Buku Belum Dikembalikan (<?php echo count($late_loans); ?> buku)
                    </h3>
                    <span style="font-size: 0.8rem; color: var(--text-muted); background: #fef2f2; padding: 0.3rem 0.75rem; border-radius: 20px;">Denda tersimpan otomatis saat buku dikembalikan</span>
                </div>
                <div style="overflow-x: auto; margin-top: 1rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Buku yang Dipinjam</th>
                                <th>Jatuh Tempo</th>
                                <th style="text-align:center;">Hari Terlambat</th>
                                <th style="text-align:right;">Estimasi Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($late_loans as $ll): ?>
                            <tr style="background: #fff5f5;">
                                <td><strong><?php echo htmlspecialchars($ll['member_name']); ?></strong><br><small style="color:var(--text-muted);"><?php echo htmlspecialchars($ll['member_username']); ?></small></td>
                                <td><?php echo htmlspecialchars($ll['book_title']); ?></td>
                                <td><small style="color:#ef4444; font-weight:700;"><?php echo date('d M Y', strtotime($ll['due_date'])); ?></small></td>
                                <td style="text-align:center;"><span style="background:#fef2f2; color:#b91c1c; padding:0.2rem 0.7rem; border-radius:20px; font-size:0.82rem; font-weight:700;"><?php echo $ll['days_late']; ?> hari</span></td>
                                <td style="text-align:right; font-weight:700; color:#b91c1c;">Rp <?php echo number_format($ll['amount'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabel Riwayat Denda -->
            <div class="content-card">
                <div class="card-header">
                    <h3 style="font-size: 1rem; font-weight: 700;">Riwayat Denda Tersimpan</h3>
                    <form method="GET" style="display:flex; gap:0.6rem; align-items:center;">
                        <input type="hidden" name="tab" value="denda">
                        <input type="text" name="search" placeholder="Cari nama / judul buku..." style="padding:0.55rem 1rem; border:1px solid #e2e8f0; border-radius:6px; width:210px; font-size:0.88rem;" value="<?php echo htmlspecialchars($search_query); ?>">
                        <select name="denda_status" style="padding:0.55rem 0.75rem; border:1px solid #e2e8f0; border-radius:6px; font-size:0.88rem;">
                            <option value="">Semua Status</option>
                            <option value="belum_bayar" <?php echo $denda_status_filter=='belum_bayar'?'selected':''; ?>>Belum Bayar</option>
                            <option value="lunas" <?php echo $denda_status_filter=='lunas'?'selected':''; ?>>Lunas</option>
                        </select>
                        <button type="submit" class="btn-primary" style="padding:0.55rem 1rem;"><i class="fas fa-filter"></i></button>
                        <?php if($search_query || $denda_status_filter): ?>
                            <a href="admin.php?tab=denda" class="btn-outline" style="padding:0.55rem 1rem;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="overflow-x:auto; margin-top:1rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Member</th>
                                <th>Buku</th>
                                <th>Jatuh Tempo</th>
                                <th style="text-align:center;">Keterlambatan</th>
                                <th style="text-align:right;">Nominal</th>
                                <th style="text-align:center;">Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(empty($fines_list)): ?>
                            <tr>
                                <td colspan="8" style="text-align:center; padding:2.5rem; color:var(--text-muted);">
                                    <i class="fas fa-check-circle" style="font-size:2.5rem; display:block; margin-bottom:0.5rem; opacity:0.3; color:#22c55e;"></i>
                                    Belum ada data denda. Buat tabel dahulu via <a href="create_fines_table.php" target="_blank" style="color:var(--primary);">create_fines_table.php</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($fines_list as $fine): ?>
                            <tr>
                                <td style="color:var(--text-muted); font-size:0.82rem;">#<?php echo $fine['id']; ?></td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.6rem;">
                                        <div style="width:30px; height:30px; border-radius:50%; background:#fef2f2; color:#b91c1c; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.78rem; flex-shrink:0;"><?php echo strtoupper(substr($fine['member_name'], 0, 1)); ?></div>
                                        <div><strong style="font-size:0.9rem;"><?php echo htmlspecialchars($fine['member_name']); ?></strong><br><small style="color:var(--text-muted);"><?php echo htmlspecialchars($fine['member_username']); ?></small></div>
                                    </div>
                                </td>
                                <td style="font-size:0.88rem;"><?php echo htmlspecialchars($fine['book_title']); ?></td>
                                <td><small style="color:#ef4444; font-weight:600;"><?php echo date('d M Y', strtotime($fine['due_date'])); ?></small></td>
                                <td style="text-align:center;"><span style="background:#fef2f2; color:#b91c1c; padding:0.2rem 0.65rem; border-radius:20px; font-size:0.8rem; font-weight:600;"><?php echo $fine['days_late']; ?> hari</span></td>
                                <td style="text-align:right; font-weight:700; font-size:0.95rem; color:<?php echo $fine['status']=='lunas' ? '#15803d' : '#b91c1c'; ?>;">Rp <?php echo number_format($fine['amount'], 0, ',', '.'); ?></td>
                                <td style="text-align:center;">
                                    <?php if($fine['status'] == 'belum_bayar'): ?>
                                        <span style="background:#fef2f2; color:#b91c1c; padding:0.25rem 0.7rem; border-radius:20px; font-size:0.78rem; font-weight:600; white-space:nowrap;"><i class="fas fa-clock"></i> Belum Bayar</span>
                                    <?php else: ?>
                                        <span style="background:#f0fdf4; color:#15803d; padding:0.25rem 0.7rem; border-radius:20px; font-size:0.78rem; font-weight:600; white-space:nowrap;"><i class="fas fa-check-circle"></i> Lunas</span>
                                        <?php if($fine['paid_at']): ?><br><small style="color:var(--text-muted); font-size:0.72rem;"><?php echo date('d M Y', strtotime($fine['paid_at'])); ?></small><?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:center;">
                                    <?php if($fine['status'] == 'belum_bayar'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="mark_fine_paid">
                                            <input type="hidden" name="fine_id" value="<?php echo $fine['id']; ?>">
                                            <input type="hidden" name="tab" value="denda">
                                            <button type="submit" style="background:#22c55e; color:white; border:none; padding:0.4rem 0.8rem; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer; white-space:nowrap;" onclick="return confirm('Tandai denda ini sudah lunas?')"><i class="fas fa-check"></i> Tandai Lunas</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted); font-size:0.82rem;">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if(!empty($fines_list)): ?>
                <div style="padding:1rem 0 0; display:flex; justify-content:space-between; align-items:center; color:var(--text-muted); font-size:0.85rem; border-top:1px solid #f1f5f9; margin-top:0.5rem;">
                    <span>Total: <strong><?php echo count($fines_list); ?></strong> record denda</span>
                    <span>Belum dibayar: <strong style="color:#b91c1c;"><?php echo $fine_stats['unpaid_count']; ?> kasus</strong></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Peminjaman Tab -->
        <div id="peminjaman" class="tab-content <?php echo $active_tab == 'peminjaman' ? 'active' : ''; ?>">
            <div class="admin-header">
                <h1 style="color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">Kelola Transaksi Peminjaman & Pengembalian</h1>
                <form method="GET" class="filter-bar glass">
                    <input type="hidden" name="tab" value="peminjaman">
                    <input type="text" name="search" placeholder="Cari nama member/buku..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="pinjam" <?php echo $status_filter == 'pinjam' ? 'selected' : ''; ?>>Pinjam</option>
                        <option value="kembali" <?php echo $status_filter == 'kembali' ? 'selected' : ''; ?>>Halaman Selesai</option>
                        <option value="terlambat" <?php echo $status_filter == 'terlambat' ? 'selected' : ''; ?>>Terlambat</option>
                        <option value="ditolak" <?php echo $status_filter == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                    </select>
                    <button type="submit" class="btn-add" style="padding: 0.5rem 1rem;"><i class="fas fa-filter"></i></button>
                    <?php if($search_query || $status_filter): ?>
                        <a href="admin.php?tab=peminjaman" class="action-btn" title="Reset"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="admin-card card-refined" style="margin-top: 2rem;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nama Peminjam</th>
                            <th>Buku & Kategori</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($loans as $loan): ?>
                        <tr>
                            <td>
                                <strong><?php echo $loan['member_name']; ?></strong><br>
                                <small style="color: var(--text-muted);">Member ID: #<?php echo $loan['member_id']; ?></small>
                            </td>
                            <td>
                                <strong><?php echo $loan['book_title']; ?></strong><br>
                                <span class="book-badge" style="font-size: 0.6rem;"><?php echo $loan['book_category']; ?></span>
                            </td>
                            <td>
                                <small><?php echo date('d M Y', strtotime($loan['loan_date'])); ?></small>
                            </td>
                            <td>
                                <small style="<?php echo (strtotime($loan['due_date']) < time() && $loan['status'] == 'pinjam') ? 'color: #ef4444; font-weight: bold;' : ''; ?>">
                                    <?php echo date('d M Y', strtotime($loan['due_date'])); ?>
                                </small>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $loan['status']; ?>">
                                    <?php echo ucfirst($loan['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if($loan['status'] == 'pinjam'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="return">
                                        <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                                        <input type="hidden" name="tab" value="peminjaman">
                                        <button type="submit" class="action-btn" title="Kembalikan Buku" style="background: var(--primary); color: white;">
                                            <i class="fas fa-undo"></i> Kembali
                                        </button>
                                    </form>
                                <?php elseif($loan['status'] == 'pending'): ?>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                                            <input type="hidden" name="tab" value="peminjaman">
                                            <button type="submit" class="action-btn" title="Setujui" style="background: #22c55e; color: white;">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="reject">
                                            <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                                            <input type="hidden" name="tab" value="peminjaman">
                                            <button type="submit" class="action-btn delete" title="Tolak" style="background: #ef4444; color: white;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.8rem;">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($loans)): ?>
                            <tr><td colspan="6" style="text-align: center; padding: 2rem;">Belum ada data peminjaman.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>

        <!-- Laporan Tab -->
        <div id="laporan" class="tab-content <?php echo $active_tab == 'laporan' ? 'active' : ''; ?>">
            <div class="admin-header">
                <h1>Laporan Perpustakaan</h1>
                <p style="color: var(--text-muted);">Analisa aktivitas peminjaman bulanan dan tahunan.</p>
            </div>

            <?php 
                $f_month = isset($_GET['f_month']) ? $_GET['f_month'] : date('m');
                $f_year = isset($_GET['f_year']) ? $_GET['f_year'] : date('Y');
                $report = getLibraryReport($f_month, $f_year);
            ?>

            <div class="admin-card card-refined" style="margin-top: 2rem;">
                <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                    <div class="form-group" style="margin:0; flex: 1; min-width: 150px;">
                        <label>Pilih Bulan</label>
                        <select name="f_month">
                            <?php 
                            $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                            foreach($months as $i => $m): ?>
                                <option value="<?php echo $i+1; ?>" <?php echo $f_month == ($i+1) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0; flex: 1; min-width: 120px;">
                        <label>Pilih Tahun</label>
                        <select name="f_year">
                            <?php for($y = 2024; $y <= date('Y'); $y++): ?>
                                <option value="<?php echo $y; ?>" <?php echo $f_year == $y ? 'selected' : ''; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-add" style="padding: 0.8rem 1.5rem; border: none; height: 50px;">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <button type="button" onclick="window.print()" class="btn-import" style="padding: 0.8rem 1.5rem; border: none; height: 50px;">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </form>
            </div>

            <div class="summary-cards" style="margin-top: 2rem;">
                <div class="summary-card glass" style="border-left: 4px solid var(--primary);">
                    <div class="summary-info">
                        <h4>Total Pinjam</h4>
                        <span class="count"><?php echo $report['stats']['total']; ?></span>
                    </div>
                </div>
                <div class="summary-card glass" style="border-left: 4px solid #10b981;">
                    <div class="summary-info">
                        <h4>Berhasil Kembali</h4>
                        <span class="count"><?php echo $report['stats']['returned']; ?></span>
                    </div>
                </div>
                <div class="summary-card glass" style="border-left: 4px solid #ef4444;">
                    <div class="summary-info">
                        <h4>Terlambat/Masih Pinjam</h4>
                        <span class="count"><?php echo $report['stats']['late']; ?></span>
                    </div>
                </div>
            </div>

            <div class="admin-card card-refined" style="margin-top: 2rem;">
                <h3>Detail Transaksi: <?php echo $months[$f_month-1] . " " . $f_year; ?></h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($report['loans'] as $rl): ?>
                        <tr>
                            <td><?php echo $rl['member_name']; ?></td>
                            <td><?php echo $rl['book_title']; ?></td>
                            <td><?php echo date('d M Y', strtotime($rl['loan_date'])); ?></td>
                            <td><span class="status-badge status-<?php echo $rl['status']; ?>"><?php echo ucfirst($rl['status']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($report['loans'])): ?>
                            <tr><td colspan="4" style="text-align: center; padding: 2rem;">Tidak ada aktivitas di periode ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Pesan Masuk Tab -->
        <div id="pesan" class="tab-content <?php echo $active_tab == 'pesan' ? 'active' : ''; ?>">
            <div class="admin-header">
                <h1>Pesan Masuk (Kontak)</h1>
                <form method="GET" class="filter-bar glass">
                    <input type="hidden" name="tab" value="pesan">
                    <input type="text" name="search" placeholder="Cari pengirim/subjek..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" class="btn-add" style="padding: 0.5rem 1rem;"><i class="fas fa-filter"></i></button>
                    <?php if($search_query): ?>
                        <a href="admin.php?tab=pesan" class="action-btn" title="Reset"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="admin-card card-refined" style="margin-top: 2rem;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengirim</th>
                            <th>Subjek & Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($messages as $msg): ?>
                        <tr>
                            <td style="white-space: nowrap;">
                                <small><?php echo date('d M Y', strtotime($msg['created_at'])); ?></small><br>
                                <small style="opacity: 0.6;"><?php echo date('H:i', strtotime($msg['created_at'])); ?> WIB</small>
                            </td>
                            <td>
                                <strong><?php echo $msg['name']; ?></strong><br>
                                <small style="color: var(--text-muted);"><?php echo $msg['email']; ?></small>
                            </td>
                            <td>
                                <strong style="color: var(--accent);"><?php echo $msg['subject']; ?></strong><br>
                                <p style="font-size: 0.85rem; margin-top: 0.5rem; line-height: 1.5;"><?php echo $msg['message']; ?></p>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_message">
                                    <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                    <input type="hidden" name="tab" value="pesan">
                                    <button type="submit" class="action-btn delete" onclick="return confirm('Hapus pesan ini?')" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($messages)): ?>
                            <tr><td colspan="4" style="text-align: center; padding: 2rem;">Tidak ada pesan masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Manajemen Berita Tab -->
        <div id="berita-admin" class="tab-content <?php echo $active_tab == 'berita-admin' ? 'active' : ''; ?>">
            <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 2rem;">
                    <div>
                        <h1>Manajemen Berita</h1>
                        <p style="color: var(--text-muted);">Kelola artikel dan pengumuman.</p>
                    </div>
                    <form method="GET" class="filter-bar glass">
                        <input type="hidden" name="tab" value="berita-admin">
                        <input type="text" name="search" placeholder="Cari judul..." value="<?php echo htmlspecialchars($search_query); ?>">
                        <select name="category">
                            <option value="">Semua Kategori</option>
                            <option value="Kegiatan" <?php echo $cat_filter == 'Kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                            <option value="Suasana" <?php echo $cat_filter == 'Suasana' ? 'selected' : ''; ?>>Suasana</option>
                            <option value="Koleksi Baru" <?php echo $cat_filter == 'Koleksi Baru' ? 'selected' : ''; ?>>Koleksi Baru</option>
                            <option value="Pengumuman" <?php echo $cat_filter == 'Pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                        </select>
                        <button type="submit" class="btn-add" style="padding: 0.5rem 1rem;"><i class="fas fa-filter"></i></button>
                        <?php if($search_query || $cat_filter): ?>
                            <a href="admin.php?tab=berita-admin" class="action-btn" title="Reset"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
                <button class="btn-add" onclick="openNewsModal()">
                    <i class="fas fa-plus"></i> Tambah Berita
                </button>
            </div>

            <div class="admin-card card-refined" style="margin-top: 2rem;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul & Kategori</th>
                            <th>Ringkasan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($news_list as $news): ?>
                        <tr>
                            <td><img src="<?php echo $news['image']; ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 8px;"></td>
                            <td>
                                <strong><?php echo $news['title']; ?></strong><br>
                                <span class="status-badge" style="background: var(--accent); font-size: 0.7rem;"><?php echo $news['category']; ?></span>
                            </td>
                            <td style="max-width: 300px;"><?php echo (strlen($news['excerpt']) > 80) ? substr($news['excerpt'], 0, 80) . '...' : $news['excerpt']; ?></td>
                            <td><small><?php echo date('d M Y', strtotime($news['created_at'])); ?></small></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="action-btn" onclick='editNews(<?php echo json_encode($news); ?>)' title="Edit"><i class="fas fa-edit"></i></button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete_news">
                                        <input type="hidden" name="id" value="<?php echo $news['id']; ?>">
                                        <input type="hidden" name="tab" value="berita-admin">
                                        <button type="submit" class="action-btn delete" onclick="return confirm('Hapus berita ini?')" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($news_list)): ?>
                            <tr><td colspan="5" style="text-align: center; padding: 2rem;">Belum ada berita yang dibuat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Form -->
    <div id="bookModal" class="modal">
        <div class="modal-content glass" style="width: 500px;">
            <h3 id="modalTitle">Tambah Buku Baru</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="form-id" value="">
                <input type="hidden" name="old_cover" id="form-old-cover" value="">
                <input type="hidden" name="old_pdf" id="form-old-pdf" value="">
                <input type="hidden" name="tab" value="buku">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="title" id="form-title" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="author" id="form-author" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" id="form-isbn" placeholder="Contoh: 978-602-...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="category" id="form-category" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stock" id="form-stock" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Unggah Sampul (Gambar)</label>
                    <input type="file" name="cover" accept="image/*" style="border: 1px dashed var(--primary); padding: 0.5rem;">
                </div>

                <div class="form-group">
                    <label>Unggah File Buku (PDF)</label>
                    <input type="file" name="pdf" accept="application/pdf" style="border: 1px dashed var(--accent); padding: 0.5rem;">
                </div>

                <div style="display:flex; gap:1rem; margin-top:2rem;">
                    <button type="submit" class="btn-add" style="flex:1;">Simpan Data</button>
                    <button type="button" class="btn-profile" style="flex:1; background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; font-weight:600;" onclick="closeModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal News -->
    <div id="newsModal" class="modal">
        <div class="modal-content glass" style="width: 600px;">
            <h3 id="newsModalTitle">Tambah Berita Baru</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_news">
                <input type="hidden" name="id" id="news-id" value="">
                <input type="hidden" name="old_image" id="news-old-image" value="">
                <input type="hidden" name="tab" value="berita-admin">
                
                <div class="form-group">
                    <label>Judul Berita</label>
                    <input type="text" name="title" id="news-title" required placeholder="Masukkan judul menarik...">
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" id="news-category" style="width: 100%; padding: 1rem; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 12px; color: white;">
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Suasana">Suasana</option>
                        <option value="Koleksi Baru">Koleksi Baru</option>
                        <option value="Pengumuman">Pengumuman</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" id="news-excerpt" rows="2" style="width:100%; background:var(--glass); border:1px solid var(--glass-border); border-radius:12px; color:white; padding:1rem;" required></textarea>
                </div>

                <div class="form-group">
                    <label>Konten Lengkap</label>
                    <textarea name="content" id="news-content" rows="4" style="width:100%; background:var(--glass); border:1px solid var(--glass-border); border-radius:12px; color:white; padding:1rem;" required></textarea>
                </div>

                <div class="form-group">
                    <label>Unggah Gambar Berita</label>
                    <input type="file" name="image" accept="image/*" style="border: 1px dashed var(--primary); padding: 0.5rem; width: 100%;">
                </div>

                <div style="display:flex; gap:1rem; margin-top:2rem;">
                    <button type="submit" class="btn-add" style="flex:1;">Simpan Berita</button>
                    <button type="button" class="btn-profile" style="flex:1; background:var(--glass);" onclick="closeNewsModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            document.querySelectorAll('.sidebar-menu a').forEach(link => link.classList.remove('active'));
            if(event.currentTarget) event.currentTarget.classList.add('active');
        }

        function openModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Buku Baru';
            document.getElementById('form-id').value = '';
            document.getElementById('form-old-cover').value = '';
            document.getElementById('form-old-pdf').value = '';
            document.querySelectorAll('#bookModal input[type="text"], #bookModal input[type="number"], #bookModal input[type="file"]').forEach(i => i.value = '');
            document.getElementById('bookModal').style.display = 'flex';
        }

        function editBook(book) {
            document.getElementById('modalTitle').innerText = 'Edit Buku';
            document.getElementById('form-id').value = book.id;
            document.getElementById('form-title').value = book.title;
            document.getElementById('form-author').value = book.author;
            document.getElementById('form-isbn').value = book.isbn || '';
            document.getElementById('form-category').value = book.category;
            document.getElementById('form-stock').value = book.stock;
            document.getElementById('form-old-cover').value = book.cover;
            document.getElementById('form-old-pdf').value = book.pdf_file || '';
            document.getElementById('bookModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('bookModal').style.display = 'none';
        }

        /* News Functions */
        function openNewsModal() {
            document.getElementById('newsModalTitle').innerText = 'Tambah Berita Baru';
            document.getElementById('news-id').value = '';
            document.getElementById('news-old-image').value = '';
            document.getElementById('news-title').value = '';
            document.getElementById('news-excerpt').value = '';
            document.getElementById('news-content').value = '';
            document.getElementById('news-category').value = 'Kegiatan';
            document.getElementById('newsModal').style.display = 'flex';
        }

        function editNews(news) {
            document.getElementById('newsModalTitle').innerText = 'Edit Berita';
            document.getElementById('news-id').value = news.id;
            document.getElementById('news-title').value = news.title;
            document.getElementById('news-excerpt').value = news.excerpt;
            document.getElementById('news-content').value = news.content;
            document.getElementById('news-category').value = news.category;
            document.getElementById('news-old-image').value = news.image;
            document.getElementById('newsModal').style.display = 'flex';
        }

        function closeNewsModal() {
            document.getElementById('newsModal').style.display = 'none';
        }


        /* News Functions */
        function openNewsModal() {
            document.getElementById('newsModalTitle').innerText = 'Tambah Berita Baru';
            document.getElementById('news-id').value = '';
            document.getElementById('news-old-image').value = '';
            document.getElementById('news-title').value = '';
            document.getElementById('news-excerpt').value = '';
            document.getElementById('news-content').value = '';
            document.getElementById('news-category').value = 'Kegiatan';
            document.getElementById('newsModal').style.display = 'flex';
        }

        function editNews(news) {
            document.getElementById('newsModalTitle').innerText = 'Edit Berita';
            document.getElementById('news-id').value = news.id;
            document.getElementById('news-title').value = news.title;
            document.getElementById('news-excerpt').value = news.excerpt;
            document.getElementById('news-content').value = news.content;
            document.getElementById('news-category').value = news.category;
            document.getElementById('news-old-image').value = news.image;
            document.getElementById('newsModal').style.display = 'flex';
        }

        function closeNewsModal() {
            document.getElementById('newsModal').style.display = 'none';
        }

        // Script untuk Grafik Peminjaman
        const ctx = document.getElementById('loanChart').getContext('2d');
        const loanData = <?php echo json_encode($stats['chart_data']); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: loanData.map(d => d.label),
                datasets: [{
                    label: 'Peminjaman',
                    data: loanData.map(d => d.count),
                    borderColor: '#0061FF',
                    backgroundColor: 'rgba(0, 97, 255, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#0061FF',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>
</html>
