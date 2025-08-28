<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$filter     = $_GET['filter'] ?? '';
$minggu_ke  = $_GET['minggu'] ?? '';
$bulan      = $_GET['bulan'] ?? '';
$tahun      = $_GET['tahun'] ?? date('Y');

$where = [];

if ($filter == 'mingguan' && $minggu_ke && $bulan) {
    $start_date = date("Y-m-d", strtotime("$tahun-$bulan-01 +".(($minggu_ke - 1) * 7)." days"));
    $end_date   = date("Y-m-d", strtotime("$start_date +6 days"));
    $where[]    = "tanggal BETWEEN '$start_date' AND '$end_date'";
}

if ($filter == 'bulanan' && $bulan) {
    $where[] = "MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'";
}

if ($filter == 'tahunan' && $tahun) {
    $where[] = "YEAR(tanggal) = '$tahun'";
}

$filter_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Pemasukan
$query_penjualan = "
    SELECT pj.id_penjualan, pj.tanggal, (pj.jumlah_kg * pj.harga_satuan) as total, pb.nama as pembeli
    FROM penjualan pj
    LEFT JOIN pembeli pb ON pj.id_pembeli = pb.id_pembeli
    $filter_sql
    ORDER BY pj.tanggal ASC
";
$penjualan = mysqli_query($conn, $query_penjualan);

// Pengeluaran
$query_pengeluaran = "
    SELECT id_pengeluaran, tanggal, nominal, keterangan
    FROM pengeluaran
    $filter_sql
    ORDER BY tanggal ASC
";
$pengeluaran = mysqli_query($conn, $query_pengeluaran);

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Keuangan</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin:40px; 
            background:rgb(157, 188, 235);
            color:#333;
        }
        .header {
            text-align:center;
            margin-bottom:20px;
        }
        .header img {
            width:70px;
            height:auto;
            margin-bottom:10px;
        }
        .header h1 {
            margin:0;
            font-size:22px;
            color:#2c3e50;
        }
        .header p {
            margin:5px 0 0;
            font-size:14px;
            color:#555;
        }
        h2 {
            text-align:center; 
            margin:20px 0 10px; 
            font-size:18px;
            color:#2c3e50;
        }
        table { 
            width:100%; 
            border-collapse:collapse; 
            margin-top:15px; 
            background:#fff;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }
        th, td { 
            border:1px solid #ddd; 
            padding:8px; 
            text-align:center; 
        }
        th { 
            background:#2c3e50; 
            color:#fff; 
            font-weight:600;
        }
        .total-row { 
            font-weight:bold; 
            background:#ecf9ec; 
        }
        .saldo-box {
            margin-top:20px; 
            padding:15px; 
            background:#dff0d8; 
            border:1px solid #b2d8b2;
            font-size:16px; 
            font-weight:bold; 
            color:#2e7d32;
            width:fit-content;
        }
        .no-print { 
            margin-top:25px; 
            text-align:center; 
        }
        .no-print button, .no-print a {
            padding:8px 15px;
            margin:5px;
            border:none;
            border-radius:6px;
            cursor:pointer;
            text-decoration:none;
            font-size:14px;
        }
        .no-print button {
            background:#2c3e50; 
            color:#fff;
        }
        .no-print a {
            background:#ddd; 
            color:#333;
        }
        @media print {
            .no-print { display:none; }
            body { background:#fff; margin:20px; }
            table { box-shadow:none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="lelel.png" alt="Logo">
        <h1>Laporan Keuangan Budidaya Lele</h1>
        <p>Periode: <?= ucfirst($filter) ?> - Tahun <?= $tahun ?></p>
    </div>

    <h2>Pemasukan</h2>
    <table>
        <tr><th>No</th><th>Tanggal</th><th>Pembeli</th><th>Total (Rp)</th></tr>
        <?php $no=1; $total_pm=0; while($row=mysqli_fetch_assoc($penjualan)): $total_pm+=$row['total']; ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['pembeli'] ?></td>
            <td><?= rupiah($row['total']) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr class="total-row">
            <td colspan="3">Total Pemasukan</td>
            <td><?= rupiah($total_pm) ?></td>
        </tr>
    </table>

    <h2>Pengeluaran</h2>
    <table>
        <tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th>Nominal (Rp)</th></tr>
        <?php $no=1; $total_pg=0; while($row=mysqli_fetch_assoc($pengeluaran)): $total_pg+=$row['nominal']; ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['keterangan'] ?></td>
            <td><?= rupiah($row['nominal']) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr class="total-row">
            <td colspan="3">Total Pengeluaran</td>
            <td><?= rupiah($total_pg) ?></td>
        </tr>
    </table>

    <div class="saldo-box">
        Saldo Akhir: <?= rupiah($total_pm - $total_pg) ?>
    </div>

    <div class="no-print">
        <button onclick="window.print()">🖨 Cetak</button>
        <a href="laporan.php">Kembali</a>
    </div>
</body>
</html>
