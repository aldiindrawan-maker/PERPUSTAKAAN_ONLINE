<?php
include_once 'koneksi.php';
include_once 'functions.php';

// Proteksi Halaman
if (!isAdmin()) {
    die("Akses ditolak. Anda harus login sebagai admin.");
}

$periode = $_GET['periode'] ?? 'semua';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$where = "WHERE 1=1";
$subtitle = "Semua Waktu";

if ($periode == 'hari_ini') {
    $where .= " AND DATE(l.loan_date) = CURDATE()";
    $subtitle = "Hari Ini (" . date('d F Y') . ")";
} elseif ($periode == 'minggu_ini') {
    $where .= " AND YEARWEEK(l.loan_date, 1) = YEARWEEK(CURDATE(), 1)";
    $subtitle = "Minggu Ini";
} elseif ($periode == 'bulan_ini') {
    $where .= " AND MONTH(l.loan_date) = MONTH(CURDATE()) AND YEAR(l.loan_date) = YEAR(CURDATE())";
    $subtitle = "Bulan Ini (" . date('F Y') . ")";
} elseif ($periode == 'tahun_ini') {
    $where .= " AND YEAR(l.loan_date) = YEAR(CURDATE())";
    $subtitle = "Tahun Ini (" . date('Y') . ")";
} elseif ($periode == 'kustom') {
    if (!empty($start_date) && !empty($end_date)) {
        $where .= " AND DATE(l.loan_date) >= '$start_date' AND DATE(l.loan_date) <= '$end_date'";
        $subtitle = "Periode: " . date('d/m/Y', strtotime($start_date)) . " s/d " . date('d/m/Y', strtotime($end_date));
    }
}

$query = "SELECT l.*, b.title as book_title, b.category as book_category, m.full_name as member_name 
          FROM loans l 
          JOIN books b ON l.book_id = b.id 
          JOIN members m ON l.member_id = m.id 
          $where
          ORDER BY l.loan_date DESC";

$result = mysqli_query($conn, $query);
$loans = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Calculate Stats
$total_trx = count($loans);
$returned = 0;
$late = 0;
$active = 0;
foreach ($loans as $l) {
    if ($l['status'] == 'kembali') $returned++;
    elseif ($l['status'] == 'terlambat' || (strtotime($l['due_date']) < time() && $l['status'] == 'pinjam')) $late++;
    elseif ($l['status'] == 'pinjam') $active++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - E-Library Nasional</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header h2 {
            margin: 5px 0 0;
            font-size: 18px;
            font-weight: normal;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
        }
        .report-info {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }
        .stats-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-item {
            border: 1px solid #000;
            padding: 15px;
            text-align: center;
        }
        .stat-item .val {
            font-size: 24px;
            font-weight: bold;
            margin-top: 5px;
        }
        .signature {
            float: right;
            width: 250px;
            text-align: center;
            margin-top: 50px;
        }
        .signature-name {
            margin-top: 80px;
            font-weight: bold;
            text-decoration: underline;
        }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #6366f1; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            🖨️ Cetak Dokumen Ini
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #ef4444; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h1>LAPORAN TRANSAKSI PEMINJAMAN</h1>
        <h2>PERPUSTAKAAN SMKS SITI BANUN</h2>
        <p>Jl. Pendidikan No. 123, Kota Pendidikan, Provinsi Ilmu</p>
    </div>

    <div class="report-info">
        <div>
            <strong>Periode Laporan:</strong> <?php echo $subtitle; ?><br>
            <strong>Tanggal Cetak:</strong> <?php echo date('d F Y H:i'); ?>
        </div>
        <div>
            <strong>Dicetak Oleh:</strong> <?php echo $_SESSION['user']['full_name']; ?> (Admin)
        </div>
    </div>

    <div class="stats-box">
        <div class="stat-item">
            <div>Total Transaksi</div>
            <div class="val"><?php echo $total_trx; ?></div>
        </div>
        <div class="stat-item">
            <div>Peminjaman Aktif</div>
            <div class="val"><?php echo $active; ?></div>
        </div>
        <div class="stat-item">
            <div>Sudah Kembali</div>
            <div class="val"><?php echo $returned; ?></div>
        </div>
        <div class="stat-item">
            <div>Terlambat</div>
            <div class="val"><?php echo $late; ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Peminjam</th>
                <th width="25%">Judul Buku</th>
                <th width="15%">Tanggal Pinjam</th>
                <th width="15%">Jatuh Tempo</th>
                <th width="20%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($loans)): ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada transaksi pada periode ini.</td>
            </tr>
            <?php else: ?>
                <?php $no=1; foreach($loans as $loan): ?>
                <tr>
                    <td style="text-align: center;"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($loan['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($loan['book_title']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($loan['loan_date'])); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($loan['due_date'])); ?></td>
                    <td>
                        <?php 
                        if ($loan['status'] == 'pinjam' && strtotime($loan['due_date']) < time()) {
                            echo "TERLAMBAT";
                        } else {
                            echo strtoupper($loan['status']); 
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature">
        <p>Kota Pendidikan, <?php echo date('d F Y'); ?></p>
        <p>Kepala Perpustakaan,</p>
        <div class="signature-name">( _________________________ )</div>
        <p>NIP. .........................</p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
