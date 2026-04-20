<?php
include_once 'koneksi.php';

$sql = "CREATE TABLE IF NOT EXISTS fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    member_id INT NOT NULL,
    days_late INT NOT NULL DEFAULT 0,
    amount INT NOT NULL DEFAULT 0,
    status ENUM('belum_bayar', 'lunas') DEFAULT 'belum_bayar',
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green; font-family:sans-serif;'>✅ Tabel <code>fines</code> berhasil dibuat!</h2>";
    echo "<p style='font-family:sans-serif;'>Silakan kembali ke <a href='admin.php?tab=denda'>halaman admin → tab Denda</a>.</p>";
} else {
    // Cek apakah sudah ada
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'fines'");
    if (mysqli_num_rows($check) > 0) {
        echo "<h2 style='color:blue; font-family:sans-serif;'>ℹ️ Tabel <code>fines</code> sudah ada sebelumnya.</h2>";
        echo "<p style='font-family:sans-serif;'>Silakan kembali ke <a href='admin.php?tab=denda'>halaman admin → tab Denda</a>.</p>";
    } else {
        echo "<h2 style='color:red; font-family:sans-serif;'>❌ Gagal membuat tabel: " . mysqli_error($conn) . "</h2>";
    }
}
?>
