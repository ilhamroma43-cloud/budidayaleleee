<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'] ?? 'staf'; // default staf

// Hitung total penjualan
$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(jumlah_kg * harga_satuan),0) as total 
    FROM penjualan
"))['total'] ?? 0;

// Hitung total pengeluaran
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COALESCE(SUM(nominal),0) as total 
    FROM pengeluaran
"))['total'] ?? 0;

// Laba
$laba_bersih = $total_penjualan - $total_pengeluaran;

// Data laporan tabel
$laporan = mysqli_query($conn, "
    SELECT t.tanggal,
           COALESCE(SUM(pj.jumlah_kg * pj.harga_satuan),0) as penjualan,
           COALESCE(pg.total_pengeluaran,0) as pengeluaran
    FROM (
        SELECT tanggal FROM penjualan
        UNION
        SELECT tanggal FROM pengeluaran
    ) t
    LEFT JOIN penjualan pj ON pj.tanggal = t.tanggal
    LEFT JOIN (
        SELECT tanggal, SUM(nominal) as total_pengeluaran 
        FROM pengeluaran GROUP BY tanggal
    ) pg ON pg.tanggal = t.tanggal
    GROUP BY t.tanggal
    ORDER BY t.tanggal DESC
");

// Data grafik
$chartData = mysqli_query($conn, "
    SELECT t.tanggal,
           COALESCE(SUM(pj.jumlah_kg * pj.harga_satuan),0) as penjualan,
           COALESCE(pg.total_pengeluaran,0) as pengeluaran
    FROM (
        SELECT tanggal FROM penjualan
        UNION
        SELECT tanggal FROM pengeluaran
    ) t
    LEFT JOIN penjualan pj ON pj.tanggal = t.tanggal
    LEFT JOIN (
        SELECT tanggal, SUM(nominal) as total_pengeluaran 
        FROM pengeluaran GROUP BY tanggal
    ) pg ON pg.tanggal = t.tanggal
    GROUP BY t.tanggal
    ORDER BY t.tanggal ASC
");

$labels = [];
$data_penjualan = [];
$data_pengeluaran = [];
while ($row = mysqli_fetch_assoc($chartData)) {
    $labels[] = $row['tanggal'];
    $data_penjualan[] = $row['penjualan'] ?? 0;
    $data_pengeluaran[] = $row['pengeluaran'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard & Laporan Keuangan Lele</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
        body {margin:0; font-family:'Poppins',sans-serif; background:#f4f6f9; display:flex; color:#333;}
        /* Sidebar */
        .sidebar {width:230px; background:linear-gradient(180deg,#1e3c72,#2a5298); color:white; height:100vh; padding:20px; position:fixed;}
        .sidebar h2 {text-align:center; margin-bottom:30px; font-size:18px;}
        .sidebar a {display:flex; align-items:center; padding:12px 15px; margin:8px 0;
            text-decoration:none; color:white; border-radius:10px; transition:0.3s; font-size:15px;}
        .sidebar a:hover {background:rgba(255,255,255,0.2); transform:translateX(5px);}
        .sidebar a i {margin-right:10px;}
        /* Content */
        .content {flex:1; padding:25px; margin-left:250px;}
        .header {display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;}
        .header h2 {color:#1e3c72;}
        /* Cards */
        .cards {display:grid; grid-template-columns:repeat(3,1fr); gap:20px;}
        .card {border-radius:15px; padding:20px; color:white; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; transition:transform 0.2s;}
        .card:hover {transform:translateY(-6px);}
        .card h3 {font-size:14px; opacity:0.9;}
        .card p {font-size:24px; font-weight:bold; margin-top:10px;}
        .card-blue {background:linear-gradient(135deg,#3b82f6,#2563eb);}
        .card-red {background:linear-gradient(135deg,#ef4444,#dc2626);}
        .card-green {background:linear-gradient(135deg,#22c55e,#16a34a);}
        /* Grafik & Laporan */
        .row {display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-top:25px;}
        .chart-box, .table-box {background:white; padding:20px; border-radius:15px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        .chart-box h3, .table-box h3 {margin-bottom:15px; color:#2a5298;}
        table {width:100%; border-collapse:collapse; margin-top:10px; border-radius:10px; overflow:hidden;}
        th, td {padding:10px; text-align:center; font-size:14px;}
        th {background:#2a5298; color:white;}
        tr:nth-child(even){background:#f9fafb;}
        tr:hover {background:#f1f5ff;}
        /* Custom Icon Lele */
        .lele-icon {transform:rotate(-15deg); filter:drop-shadow(1px 1px 2px rgba(0,0,0,0.3));}
    </style>
</head>
<body>
<div class="sidebar">
    <h2><i class="fa-solid fa-fish lele-icon"></i> Budidaya Lele</h2>
    <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="pembeli.php"><i class="fa-solid fa-users"></i> Data Pembeli</a>
    <?php if($role === 'admin'): ?>
        <a href="penjualan.php"><i class="fa-solid fa-cart-shopping"></i> Penjualan</a>
    <?php endif; ?>
    <a href="pengeluaran.php"><i class="fa-solid fa-wallet"></i> Pengeluaran</a>
    <?php if($role === 'admin'): ?>
        <a href="laporan.php"><i class="fa-solid fa-file-lines"></i> Laporan</a>
    <?php endif; ?>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="content">
    <div class="header"><h2>Dashboard & Laporan Keuangan Lele</h2></div>

    <!-- Cards -->
    <div class="cards">
        <div class="card card-blue"><h3>Total Penjualan</h3><p>Rp <?= number_format($total_penjualan,0,',','.') ?></p></div>
        <div class="card card-red"><h3>Total Pengeluaran</h3><p>Rp <?= number_format($total_pengeluaran,0,',','.') ?></p></div>
        <div class="card card-green"><h3>Laba Bersih</h3><p>Rp <?= number_format($laba_bersih,0,',','.') ?></p></div>
    </div>

    <!-- Grafik & Laporan -->
    <div class="row">
        <div class="chart-box">
            <h3>Grafik Penjualan & Pengeluaran</h3>
            <canvas id="myChart" height="180"></canvas>
        </div>
        <div class="table-box">
            <h3>Laporan Harian</h3>
            <table>
                <tr><th>Tanggal</th><th>Penjualan</th><th>Pengeluaran</th></tr>
                <?php mysqli_data_seek($laporan, 0); while ($l = mysqli_fetch_assoc($laporan)): ?>
                <tr>
                    <td><?= $l['tanggal'] ?></td>
                    <td>Rp <?= number_format($l['penjualan'] ?? 0,0,',','.') ?></td>
                    <td>Rp <?= number_format($l['pengeluaran'] ?? 0,0,',','.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {label:'Penjualan',data:<?= json_encode($data_penjualan) ?>,
             backgroundColor:'rgba(37,99,235,0.7)', borderRadius:8},
            {label:'Pengeluaran',data:<?= json_encode($data_pengeluaran) ?>,
             backgroundColor:'rgba(239,68,68,0.7)', borderRadius:8}
        ]
    },
    options:{
        responsive:true,
        plugins:{legend:{position:'bottom'}},
        scales:{
            y:{ticks:{callback:(val)=>'Rp '+val.toLocaleString('id-ID')}}
        }
    }
});
</script>
</body>
</html>
