<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: laporan.php");
    exit;
}

$id = $_GET['id'] ?? 0;
if(!$id) {
    header("Location: laporan.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM pengeluaran WHERE id_pengeluaran=$id");
$data = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $nominal = $_POST['nominal'];

    mysqli_query($conn, "UPDATE pengeluaran 
        SET tanggal='$tanggal', keterangan='$keterangan', nominal='$nominal' 
        WHERE id_pengeluaran=$id");
    header("Location: laporan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengeluaran</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f1f8e9, #c8e6c9);
        margin: 0;
        padding: 0;
        color: #333;
    }
    .container {
        max-width: 600px;
        margin: 60px auto;
        padding: 20px;
    }
    .card {
        background: #fff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2e7d32;
    }
    label {
        display: block;
        margin-top: 12px;
        font-weight: 500;
    }
    input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-top: 6px;
        font-size: 14px;
    }
    input:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.2);
    }
    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg,#2e7d32,#388e3c);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }
    button:hover {
        background: linear-gradient(135deg,#388e3c,#2e7d32);
    }
    a.back {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        color: #fff;
        background: linear-gradient(135deg,#ff6a00,#ff9a3d);
        padding: 10px 14px;
        border-radius: 8px;
        font-weight: 500;
    }
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Edit Pengeluaran</h2>
        <form method="POST">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= $data['tanggal'] ?>" required>

            <label for="keterangan">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan" value="<?= $data['keterangan'] ?>" required>

            <label for="nominal">Nominal (Rp)</label>
            <input type="number" name="nominal" id="nominal" value="<?= $data['nominal'] ?>" required>

            <button type="submit" name="update">💾 Update Data</button>
        </form>
        <a href="laporan.php" class="back">⬅ Kembali</a>
    </div>
</div>
</body>
</html>
