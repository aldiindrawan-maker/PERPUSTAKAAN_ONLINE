<?php
include_once 'koneksi.php';
include_once 'functions.php';

// Proteksi Halaman
if (!isAdmin()) {
    die("Akses ditolak. Anda harus login sebagai admin.");
}

$periode = $_GET['periode'] ?? 'semua';
$start_date = $_GET['denda_start_date'] ?? '';
$end_date = $_GET['denda_end_date'] ?? '';
$search = $_GET['loan_search'] ?? '';
$status = $_GET['denda_status'] ?? '';

$subtitle = "Semua Riwayat Denda";

if ($periode == 'hari_ini') {
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d');
    $subtitle = "Hari Ini (" . date('d F Y') . ")";
} elseif ($periode == 'minggu_ini') {
    $start_date = date('Y-m-d', strtotime('monday this week'));
    $end_date = date('Y-m-d', strtotime('sunday this week'));
    $subtitle = "Minggu Ini";
} elseif ($periode == 'bulan_ini') {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
    $subtitle = "Bulan Ini (" . date('F Y') . ")";
} elseif ($periode == 'tahun_ini') {
    $start_date = date('Y-01-01');
    $end_date = date('Y-12-31');
    $subtitle = "Tahun Ini (" . date('Y') . ")";
} elseif ($periode == 'semua') {
    $start_date = '';
    $end_date = '';
} elseif ($periode == 'kustom') {
    if (!empty($start_date) && !empty($end_date)) {
        $subtitle = "Periode Pinjam: " . date('d/m/Y', strtotime($start_date)) . " s/d " . date('d/m/Y', strtotime($end_date));
    } elseif (!empty($start_date)) {
        $subtitle = "Mulai Tanggal Pinjam: " . date('d/m/Y', strtotime($start_date));
    } elseif (!empty($end_date)) {
        $subtitle = "Sampai Tanggal Pinjam: " . date('d/m/Y', strtotime($end_date));
    }
}

$fines_list = getFines($status, $search, $start_date, $end_date);

$total_amount = 0;
$paid_amount = 0;
$unpaid_amount = 0;
foreach($fines_list as $f) {
    $total_amount += $f['amount'];
    if($f['status'] == 'lunas') $paid_amount += $f['amount'];
    else $unpaid_amount += $f['amount'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Denda - E-Library Nasional</title>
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
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-item {
            border: 1px solid #000;
            padding: 15px;
            text-align: center;
        }
        .stat-item .val {
            font-size: 20px;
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
        <h1>LAPORAN DENDA KETERLAMBATAN</h1>
        <h2>PERPUSTAKAAN SMKS SITI BANUN</h2>
        <p>Jl. Pendidikan No. 123, Kota Pendidikan, Provinsi Ilmu</p>
    </div>

    <div class="report-info">
        <div>
            <strong>Periode Laporan:</strong> <?php echo $subtitle; ?><br>
            <strong>Status Filter:</strong> <?php echo $status ? strtoupper(str_replace('_', ' ', $status)) : 'SEMUA STATUS'; ?><br>
            <strong>Tanggal Cetak:</strong> <?php echo date('d F Y H:i'); ?>
        </div>
        <div>
            <strong>Dicetak Oleh:</strong> <?php echo $_SESSION['user']['full_name']; ?> (Admin)
        </div>
    </div>

    <div class="stats-box">
        <div class="stat-item">
            <div>Total Nominal Denda</div>
            <div class="val">Rp <?php echo number_format($total_amount, 0, ',', '.'); ?></div>
        </div>
        <div class="stat-item">
            <div>Total Denda Lunas</div>
            <div class="val">Rp <?php echo number_format($paid_amount, 0, ',', '.'); ?></div>
        </div>
        <div class="stat-item">
            <div>Total Belum Dibayar</div>
            <div class="val">Rp <?php echo number_format($unpaid_amount, 0, ',', '.'); ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Peminjam</th>
                <th width="25%">Judul Buku</th>
                <th width="15%">Telat (Hari)</th>
                <th width="15%">Nominal Denda</th>
                <th width="20%">Status Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($fines_list)): ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada riwayat denda pada kriteria ini.</td>
            </tr>
            <?php else: ?>
                <?php $no=1; foreach($fines_list as $fine): ?>
                <tr>
                    <td style="text-align: center;"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($fine['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($fine['book_title']); ?></td>
                    <td style="text-align: center;"><?php echo $fine['days_late']; ?></td>
                    <td>Rp <?php echo number_format($fine['amount'], 0, ',', '.'); ?></td>
                    <td><?php echo strtoupper(str_replace('_', ' ', $fine['status'])); ?></td>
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
