<?php
// Debug PHP: tampilkan error (hapus di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'] ?? 'staf'; // default staf

// Hitung total penjualan
$res = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah_kg * harga_satuan),0) as total FROM penjualan");
if (!$res) { die("Query total penjualan error: " . mysqli_error($conn)); }
$total_penjualan = mysqli_fetch_assoc($res)['total'] ?? 0;

// Hitung total pengeluaran
$res = mysqli_query($conn, "SELECT COALESCE(SUM(nominal),0) as total FROM pengeluaran");
if (!$res) { die("Query total pengeluaran error: " . mysqli_error($conn)); }
$total_pengeluaran = mysqli_fetch_assoc($res)['total'] ?? 0;

// Laba
$laba_bersih = $total_penjualan - $total_pengeluaran;

// Data laporan tabel
$laporan_sql = "
    SELECT t.tanggal,
           COALESCE(SUM(pj.jumlah_kg * pj.harga_satuan),0) as penjualan,
           COALESCE(SUM(pg.nominal),0) as pengeluaran
    FROM (
        SELECT tanggal FROM penjualan
        UNION
        SELECT tanggal FROM pengeluaran
    ) t
    LEFT JOIN penjualan pj ON pj.tanggal = t.tanggal
    LEFT JOIN pengeluaran pg ON pg.tanggal = t.tanggal
    GROUP BY t.tanggal
    ORDER BY t.tanggal DESC
";
$laporan = mysqli_query($conn, $laporan_sql);
if (!$laporan) { die("Query laporan error: " . mysqli_error($conn)); }

// Data grafik
$chart_sql = "
    SELECT t.tanggal,
           COALESCE(SUM(pj.jumlah_kg * pj.harga_satuan),0) as penjualan,
           COALESCE(SUM(pg.nominal),0) as pengeluaran
    FROM (
        SELECT tanggal FROM penjualan
        UNION
        SELECT tanggal FROM pengeluaran
    ) t
    LEFT JOIN penjualan pj ON pj.tanggal = t.tanggal
    LEFT JOIN pengeluaran pg ON pg.tanggal = t.tanggal
    GROUP BY t.tanggal
    ORDER BY t.tanggal ASC
";
$chartData = mysqli_query($conn, $chart_sql);
if (!$chartData) { die("Query chartData error: " . mysqli_error($conn)); }

$labels = [];
$data_penjualan = [];
$data_pengeluaran = [];
while ($row = mysqli_fetch_assoc($chartData)) {
    $labels[] = (string) $row['tanggal'];
    $data_penjualan[] = isset($row['penjualan']) ? (float)$row['penjualan'] : 0.0;
    $data_pengeluaran[] = isset($row['pengeluaran']) ? (float)$row['pengeluaran'] : 0.0;
}

$labels_json = json_encode($labels);
$penj_json   = json_encode($data_penjualan, JSON_NUMERIC_CHECK);
$peng_json   = json_encode($data_pengeluaran, JSON_NUMERIC_CHECK);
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
        .sidebar {width:230px; background:linear-gradient(180deg,#1e3c72,#2a5298); color:white; height:100vh; padding:20px; position:fixed;}
        .sidebar h2 {text-align:center; margin-bottom:30px; font-size:18px;}
        .sidebar a {display:flex; align-items:center; padding:12px 15px; margin:8px 0;
            text-decoration:none; color:white; border-radius:10px; transition:0.3s; font-size:15px;}
        .sidebar a:hover {background:rgba(255,255,255,0.2); transform:translateX(5px);}
        .sidebar a i {margin-right:10px;}
        .content {flex:1; padding:25px; margin-left:250px;}
        .header {display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;}
        .header h2 {color:#1e3c72;}
        .cards {display:grid; grid-template-columns:repeat(3,1fr); gap:20px;}
        .card {border-radius:15px; padding:20px; color:white; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; transition:transform 0.2s;}
        .card:hover {transform:translateY(-6px);}
        .card h3 {font-size:14px; opacity:0.9;}
        .card p {font-size:24px; font-weight:bold; margin-top:10px;}
        .card-blue {background:linear-gradient(135deg,#3b82f6,#2563eb);}
        .card-red {background:linear-gradient(135deg,#ef4444,#dc2626);}
        .card-green {background:linear-gradient(135deg,#22c55e,#16a34a);}
        .row {display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-top:25px;}
        .chart-box, .table-box {background:white; padding:20px; border-radius:15px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        .chart-box h3, .table-box h3 {margin-bottom:15px; color:#2a5298;}
        table {width:100%; border-collapse:collapse; margin-top:10px; border-radius:10px; overflow:hidden;}
        th, td {padding:10px; text-align:center; font-size:14px;}
        th {background:#2a5298; color:white;}
        tr:nth-child(even){background:#f9fafb;}
        tr:hover {background:#f1f5ff;}
        .lele-icon {transform:rotate(-15deg); filter:drop-shadow(1px 1px 2px rgba(0,0,0,0.3));}
        .chart-container {position:relative; width:100%; max-width:800px; height:350px; margin:0 auto;}
    </style>
</head>
<body>
<div class="sidebar">
    <h2><i class="fa-solid fa-fish lele-icon"></i> Budidaya Lele</h2>
    <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="pembeli.php"><i class="fa-solid fa-users"></i> Data Pembeli</a>
    <?php if($role === 'admin'): ?>
        <a href="penjualan.php"><i class="fa-solid fa-cart-shopping"></i> Penjualan</a>
        <a href="pengeluaran.php"><i class="fa-solid fa-wallet"></i> Pengeluaran</a>
    <?php endif; ?>
    <a href="laporan.php"><i class="fa-solid fa-file-lines"></i> Laporan</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="content">
    <div class="header">
        <h2>Dashboard Keuangan Budidaya Lele</h2>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']); ?> (<?= ucfirst($role); ?>)</p>
    </div>

    <div class="cards">
        <div class="card card-blue">
            <h3>Total Penjualan</h3>
            <p>Rp <?= number_format($total_penjualan,0,',','.'); ?></p>
        </div>
        <div class="card card-red">
            <h3>Total Pengeluaran</h3>
            <p>Rp <?= number_format($total_pengeluaran,0,',','.'); ?></p>
        </div>
        <div class="card card-green">
            <h3>Laba Bersih</h3>
            <p>Rp <?= number_format($laba_bersih,0,',','.'); ?></p>
        </div>
    </div>

    <div class="row">
        <div class="chart-box">
            <h3>Grafik Penjualan vs Pengeluaran</h3>
            <div class="chart-container">
                <canvas id="chartLaporan"></canvas>
            </div>
        </div>
        <div class="table-box">
            <h3>Laporan Harian</h3>
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Penjualan (Rp)</th>
                    <th>Pengeluaran (Rp)</th>
                    <th>Laba (Rp)</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($laporan)): ?>
                    <tr>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= number_format($row['penjualan'],0,',','.'); ?></td>
                        <td><?= number_format($row['pengeluaran'],0,',','.'); ?></td>
                        <td><?= number_format($row['penjualan'] - $row['pengeluaran'],0,',','.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

<script>
(function(){
    const labels = <?= $labels_json ?>;
    const penjualan = <?= $penj_json ?>;
    const pengeluaran = <?= $peng_json ?>;

    const ctx = document.getElementById('chartLaporan').getContext('2d');

    const gradientBlue = ctx.createLinearGradient(0, 0, 0, 400);
    gradientBlue.addColorStop(0, 'rgba(59, 130, 246, 0.9)');
    gradientBlue.addColorStop(1, 'rgba(147, 197, 253, 0.5)');

    const gradientRed = ctx.createLinearGradient(0, 0, 0, 400);
    gradientRed.addColorStop(0, 'rgba(239, 68, 68, 0.9)');
    gradientRed.addColorStop(1, 'rgba(252, 165, 165, 0.5)');

    if (window._myChart) {
        window._myChart.destroy();
    }

    window._myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Penjualan (Rp)',
                    data: penjualan,
                    backgroundColor: gradientBlue,
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                },
                {
                    label: 'Pengeluaran (Rp)',
                    data: pengeluaran,
                    backgroundColor: gradientRed,
                    borderColor: 'rgba(220, 38, 38, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                title: {
                    display: true,
                    text: 'Grafik Penjualan & Pengeluaran',
                    font: { size: 18, weight: 'bold' },
                    color: '#1e3c72'
                },
                legend: { display: true, position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.raw || 0;
                            return context.dataset.label + ': Rp ' + value.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
})();
</script>

</body>
</html>
