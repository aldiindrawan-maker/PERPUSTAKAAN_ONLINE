<?php 
include_once 'functions.php'; 

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Handle Transaction CRUD (Pending Loan)
if (isset($_POST['action']) && $_POST['action'] == 'cancel_loan') {
    $loan_id = (int)$_POST['loan_id'];
    mysqli_query($conn, "DELETE FROM loans WHERE id = $loan_id AND status = 'pending' AND member_id = {$user['id']}");
    header("Location: member.php?msg=cancel_success");
    exit;
}

// Handle Loan Request
if (isset($_GET['pinjam'])) {
    if (borrowBook($user['id'], $_GET['pinjam'])) {
        header("Location: member.php?msg=loan_success");
        exit;
    }
}

// Handle Return
if (isset($_GET['kembalikan'])) {
    if (returnBook((int)$_GET['kembalikan'])) {
        header("Location: member.php?msg=return_success");
        exit;
    }
}

// Handling Search & Filter for User
$u_search = $_GET['u_search'] ?? '';
$u_cat = $_GET['u_category'] ?? '';
$u_status = $_GET['u_status'] ?? ''; // New status filter
$u_active_tab = $_GET['tab'] ?? 'profil';

if ($u_search || $u_cat || $u_status) {
    $u_active_tab = 'katalog-buku';
}

$loans = getMemberLoans($user['id']);
$all_books = getAllBooks($u_cat ? [$u_cat] : [], $u_search, $u_status);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota | E-Library Nasional</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="index.php" class="logo">
            <i class="fas fa-robot"></i> E-Perpus SMKS SITI BANUN
        </a>
        <ul class="sidebar-menu">
            <li><a href="#" class="<?php echo $u_active_tab == 'profil' ? 'active' : ''; ?>" onclick="showTab('profil')"><i class="fas fa-user-circle"></i> Profil Saya</a></li>
            <li><a href="#" class="<?php echo $u_active_tab == 'katalog-buku' ? 'active' : ''; ?>" onclick="showTab('katalog-buku')"><i class="fas fa-book"></i> Pinjam Buku</a></li>
        </ul>
        <div style="margin-top: auto; padding: 1rem;">
            <a href="index.php?logout=1" style="color: #ef4444; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header style="margin-bottom: 2rem;">
            <h1>Halo, <?php echo $user['full_name']; ?>!</h1>
            <p style="color: var(--text-muted);">Selamat datang di dashboard perpustakaan digital Anda.</p>
        </header>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'loan_success'): ?>
            <div class="card-refined" style="padding: 1rem; background: rgba(59, 130, 246, 0.2); border: 1px solid #3b82f6; border-radius: 12px; margin-bottom: 2rem; color: #3b82f6;">
                <i class="fas fa-clock"></i> Permintaan pinjaman terkirim! Silakan tunggu persetujuan admin.
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'cancel_success'): ?>
            <div class="card-refined" style="padding: 1rem; background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; border-radius: 12px; margin-bottom: 2rem; color: #ef4444;">
                <i class="fas fa-times"></i> Permintaan peminjaman telah dibatalkan.
            </div>
        <?php endif; ?>

        <div id="profil" class="tab-content <?php echo $u_active_tab == 'profil' ? 'active' : ''; ?>" style="<?php echo $u_active_tab != 'profil' ? 'display: none;' : ''; ?>">
            <div class="grid-container" style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
                <!-- Profile Info -->
                <div class="admin-card card-refined">
                    <h3>Informasi Akun</h3>
                    <div style="margin-top: 1.5rem;">
                        <div style="margin-bottom: 1rem;">
                            <small style="color: var(--text-muted);">Username</small>
                            <p><?php echo $user['username']; ?></p>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <small style="color: var(--text-muted);">Status</small>
                            <p><span class="status-badge" style="background: var(--accent);"><?php echo strtoupper($user['role']); ?></span></p>
                        </div>
                    </div>
                </div>

                <!-- Loan History -->
                <div class="admin-card card-refined">
                    <h3>Buku yang Saya Pinjam</h3>
                    <table class="admin-table" style="margin-top: 1rem;">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($loans)): ?>
                                <tr><td colspan="5" style="text-align:center; padding: 2rem;">Belum ada buku yang dipinjam.</td></tr>
                            <?php else: ?>
                                <?php foreach($loans as $loan): ?>
                                <tr>
                                    <td style="display: flex; align-items: center; gap: 1rem;">
                                        <img src="<?php echo $loan['cover']; ?>" style="width: 45px; height: 65px; object-fit: cover; border-radius: 6px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                                        <div>
                                            <strong style="display: block;"><?php echo $loan['book_title']; ?></strong>
                                            <small style="color: var(--text-muted); font-size: 0.75rem;"><?php echo $loan['book_category']; ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo date('d M Y, H:i', strtotime($loan['loan_date'])); ?></td>
                                    <td><?php echo date('d M Y', strtotime($loan['due_date'])); ?></td>
                                    <td><span class="status-badge status-<?php echo $loan['status']; ?>"><?php echo ucfirst($loan['status']); ?></span></td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                            <?php if($loan['status'] == 'pinjam'): ?>
                                                <?php if(!empty($loan['pdf_file']) && file_exists($loan['pdf_file'])): ?>
                                                    <a href="<?php echo $loan['pdf_file']; ?>" class="action-btn" target="_blank" style="background: #22c55e; color: white; padding: 0.5rem 0.8rem; border-radius: 6px; text-decoration: none; font-size: 0.8rem; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;">
                                                        <i class="fas fa-book-reader"></i> Baca
                                                    </a>
                                                <?php endif; ?>
                                                <a href="?kembalikan=<?php echo $loan['id']; ?>" class="action-btn" style="background: #ef4444; color: white; padding: 0.5rem 0.8rem; border-radius: 6px; text-decoration: none; font-size: 0.8rem; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;" onclick="return confirm('Kembalikan buku ini?');">
                                                    <i class="fas fa-undo"></i> Kembalikan
                                                </a>
                                            <?php elseif($loan['status'] == 'pending'): ?>
                                                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                                    <small style="color: #f59e0b; font-weight: 600;"><i class="fas fa-hourglass-half"></i> Menunggu Admin</small>
                                                    <form method="POST" onsubmit="return confirm('Batalkan permintaan pinjam ini?')">
                                                        <input type="hidden" name="action" value="cancel_loan">
                                                        <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                                                        <button type="submit" class="action-btn" style="background: #64748b; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.75rem; cursor: pointer; width: 100%;">
                                                            <i class="fas fa-times"></i> Batal
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <small style="color: var(--text-muted); text-align: center;">-</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="katalog-buku" class="tab-content <?php echo $u_active_tab == 'katalog-buku' ? 'active' : ''; ?>" style="<?php echo $u_active_tab != 'katalog-buku' ? 'display: none;' : ''; ?>">
            <div class="admin-card card-refined">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h3>Pencarian & Katalog Buku</h3>
                    <form method="GET" style="display: flex; gap: 0.75rem;">
                        <input type="hidden" name="tab" value="katalog-buku">
                        <input type="text" name="u_search" placeholder="Cari judul / penulis..." style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.85rem; width: 220px;" value="<?php echo htmlspecialchars($u_search); ?>">
                        <select name="u_category" style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.85rem;">
                            <option value="">Semua Kategori</option>
                            <option value="Teknologi" <?php echo $u_cat == 'Teknologi' ? 'selected' : ''; ?>>Teknologi</option>
                            <option value="Fiksi" <?php echo $u_cat == 'Fiksi' ? 'selected' : ''; ?>>Fiksi</option>
                            <option value="Sains" <?php echo $u_cat == 'Sains' ? 'selected' : ''; ?>>Sains</option>
                            <option value="Sejarah" <?php echo $u_cat == 'Sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                            <option value="Pendidikan" <?php echo $u_cat == 'Pendidikan' ? 'selected' : ''; ?>>Pendidikan</option>
                        </select>
                        <select name="u_status" style="padding: 0.6rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.85rem;">
                            <option value="">Semua Status</option>
                            <option value="available" <?php echo $u_status == 'available' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="out_of_stock" <?php echo $u_status == 'out_of_stock' ? 'selected' : ''; ?>>Habis</option>
                        </select>
                        <button type="submit" style="background: var(--primary); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer;"><i class="fas fa-search"></i></button>
                        <?php if($u_search || $u_cat): ?>
                            <a href="member.php" style="background: #f1f5f9; color: #64748b; padding: 0.6rem; border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
                    <?php if(empty($all_books)): ?>
                        <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--text-muted);">
                            <i class="fas fa-search" style="font-size: 3rem; opacity: 0.2; margin-bottom: 1rem; display: block;"></i>
                            Buku tidak ditemukan dengan kriteria tersebut.
                        </div>
                    <?php endif; ?>
                    <?php foreach ($all_books as $book): ?>
                    <div style="background: white; border-radius: 20px; padding: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f1f5f9; text-align: center;">
                        <img src="<?php echo $book['cover']; ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px; margin-bottom: 1rem;">
                        <h4 style="font-size: 0.9rem; margin-bottom: 0.5rem;"><?php echo $book['title']; ?></h4>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem;">Stok: <?php echo $book['stock']; ?></p>
                        <a href="?pinjam=<?php echo $book['id']; ?>" style="background: var(--primary); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-decoration: none; font-size: 0.8rem; font-weight: 700;">Pinjam</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </main>

    <script>
    function showTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.getElementById(tabId).style.display = 'block';
        document.querySelectorAll('.sidebar-menu a').forEach(el => el.classList.remove('active'));
        event.currentTarget.classList.add('active');
    }
    </script>
    </main>
</body>
</html>
