<?php
session_start();
include 'navbar.php';
include 'koneksi.php';

// Batasi akses
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$role       = $_SESSION['role'] ?? 'staf'; // role login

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

// Query pemasukan
$query_penjualan = "
    SELECT pj.id_penjualan, pj.tanggal, (pj.jumlah_kg * pj.harga_satuan) as total, pb.nama as pembeli
    FROM penjualan pj
    LEFT JOIN pembeli pb ON pj.id_pembeli = pb.id_pembeli
    $filter_sql
    ORDER BY pj.tanggal ASC
";
$penjualan = mysqli_query($conn, $query_penjualan);

// Query pengeluaran
$query_pengeluaran = "
    SELECT id_pengeluaran, tanggal, nominal, keterangan
    FROM pengeluaran
    $filter_sql
    ORDER BY tanggal ASC
";
$pengeluaran = mysqli_query($conn, $query_pengeluaran);

// Laporan Minggu Ini
$hari_ini = date('Y-m-d');
$senin = date('Y-m-d', strtotime('monday this week', strtotime($hari_ini)));
$minggu = date('Y-m-d', strtotime('sunday this week', strtotime($hari_ini)));

$query_penjualan_minggu = "
    SELECT pj.id_penjualan, pj.tanggal, (pj.jumlah_kg * pj.harga_satuan) as total, pb.nama as pembeli
    FROM penjualan pj
    LEFT JOIN pembeli pb ON pj.id_pembeli = pb.id_pembeli
    WHERE tanggal BETWEEN '$senin' AND '$minggu'
    ORDER BY pj.tanggal ASC
";
$penjualan_minggu = mysqli_query($conn, $query_penjualan_minggu);

$query_pengeluaran_minggu = "
    SELECT id_pengeluaran, tanggal, nominal, keterangan
    FROM pengeluaran
    WHERE tanggal BETWEEN '$senin' AND '$minggu'
    ORDER BY tanggal ASC
";
$pengeluaran_minggu = mysqli_query($conn, $query_pengeluaran_minggu);
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: rgb(157, 188, 235);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center; /* Tambahkan ini untuk memusatkan kontainer */
            align-items: center;    /* Tambahkan ini untuk memusatkan kontainer secara vertikal */
            min-height: 100vh;      /* Pastikan tinggi halaman penuh */
        }
        .container {
            width: 90%; /* Sesuaikan lebar agar lebih fleksibel */
            max-width: 1200px; /* Maksimal lebar kontainer */
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        img.logo {
            max-width: 120px;
            margin-bottom: 10px;
        }
        h2 {
            color: #2c3e50;
            margin: 0;
        }
        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 25px;
        }
        select,
        input,
        button {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #bdc3c7;
            font-size: 14px;
        }
        button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #f1f7ff;
        }
        .total-row {
            background: #2ecc71;
            color: white;
            font-weight: bold;
        }
        .saldo {
            background: #f8f9fa;
            padding: 15px;
            margin-top: 20px;
            border-left: 5px solid #27ae60;
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
        }
        a.cetak-btn {
            display: inline-block;
            margin: 15px 0;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }
        a.cetak-btn:hover {
            background: #219150;
        }
        a.edit-btn {
            color: #f39c12;
            text-decoration: none;
            margin-right: 5px;
        }
        a.delete-btn {
            color: #e74c3c;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <img src="lelel.png" alt="Logo" class="logo">
        <h2>Laporan Keuangan</h2>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="filter-form">
        <select name="filter" required onchange="this.form.submit()">
            <option value="">-- Pilih Filter --</option>
            <option value="mingguan" <?= $filter=='mingguan'?'selected':'' ?>>Mingguan</option>
            <option value="bulanan" <?= $filter=='bulanan'?'selected':'' ?>>Bulanan</option>
            <option value="tahunan" <?= $filter=='tahunan'?'selected':'' ?>>Tahunan</option>
        </select>

        <?php if ($filter == 'mingguan'): ?>
            <select name="minggu" required>
                <option value="">-- Minggu ke --</option>
                <?php for ($i=1; $i<=4; $i++): ?>
                    <option value="<?= $i ?>" <?= $minggu_ke==$i?'selected':'' ?>>Minggu ke-<?= $i ?></option>
                <?php endfor; ?>
            </select>
            <select name="bulan" required>
                <?php for ($b=1; $b<=12; $b++): ?>
                    <option value="<?= $b ?>" <?= $bulan==$b?'selected':'' ?>><?= date("F", mktime(0,0,0,$b,1)) ?></option>
                <?php endfor; ?>
            </select>
            <input type="number" name="tahun" value="<?= $tahun ?>" required>
            <button type="submit">Tampilkan</button>
        <?php elseif ($filter == 'bulanan'): ?>
            <select name="bulan" required>
                <?php for ($b=1; $b<=12; $b++): ?>
                    <option value="<?= $b ?>" <?= $bulan==$b?'selected':'' ?>><?= date("F", mktime(0,0,0,$b,1)) ?></option>
                <?php endfor; ?>
            </select>
            <input type="number" name="tahun" value="<?= $tahun ?>" required>
            <button type="submit">Tampilkan</button>
        <?php elseif ($filter == 'tahunan'): ?>
            <input type="number" name="tahun" value="<?= $tahun ?>" required>
            <button type="submit">Tampilkan</button>
        <?php endif; ?>
    </form>

    <?php if (!empty($filter)): ?>
        <a href="cetak_laporan.php?filter=<?= $filter ?>&minggu=<?= $minggu_ke ?>&bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" 
           target="_blank" class="cetak-btn">🖨 Cetak Laporan</a>
    <?php endif; ?>

    <h3>Laporan Minggu Ini (<?= date("d M", strtotime($senin)) ?> - <?= date("d M Y", strtotime($minggu)) ?>)</h3>

    <!-- Pemasukan Minggu Ini -->
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pembeli</th>
            <th>Total (Rp)</th>
            <?php if($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php $no=1; $total_pm=0; while($row=mysqli_fetch_assoc($penjualan_minggu)): $total_pm+=$row['total']; ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['pembeli'] ?></td>
            <td><?= 'Rp '.number_format($row['total'],0,',','.') ?></td>
            <?php if($role === 'admin'): ?>
            <td>
                <a href="edit_penjualan.php?id=<?= $row['id_penjualan'] ?>" class="edit-btn">✏ Edit</a>
                <a href="delete_penjualan.php?id=<?= $row['id_penjualan'] ?>" class="delete-btn" onclick="return confirm('Yakin ingin dihapus?')">🗑 Hapus</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
        <tr class="total-row">
            <td colspan="<?= $role === 'admin' ? 4 : 3 ?>">Total Pemasukan Minggu Ini</td>
            <td><?= 'Rp '.number_format($total_pm,0,',','.') ?></td>
        </tr>
    </table>

    <!-- Pengeluaran Minggu Ini -->
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Nominal (Rp)</th>
            <?php if($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php $no=1; $total_pg=0; while($row=mysqli_fetch_assoc($pengeluaran_minggu)): $total_pg+=$row['nominal']; ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['keterangan'] ?></td>
            <td><?= 'Rp '.number_format($row['nominal'],0,',','.') ?></td>
            <?php if($role === 'admin'): ?>
            <td>
                <a href="edit_pengeluaran.php?id=<?= $row['id_pengeluaran'] ?>" class="edit-btn">✏ Edit</a>
                <a href="delete_pengeluaran.php?id=<?= $row['id_pengeluaran'] ?>" class="delete-btn" onclick="return confirm('Yakin ingin dihapus?')">🗑 Hapus</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
        <tr class="total-row">
            <td colspan="<?= $role === 'admin' ? 4 : 3 ?>">Total Pengeluaran Minggu Ini</td>
            <td><?= 'Rp '.number_format($total_pg,0,',','.') ?></td>
        </tr>
    </table>

    <div class="saldo">
        Saldo Minggu Ini : <?= 'Rp '.number_format($total_pm - $total_pg,0,',','.') ?>
    </div>
</div>

</body>
</html>
