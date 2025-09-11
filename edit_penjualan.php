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

// Ambil data penjualan
$result = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan=$id");
$data = mysqli_fetch_assoc($result);

// Jika submit form
if(isset($_POST['update'])) {
    $tanggal = $_POST['tanggal'];
    $id_pembeli = $_POST['id_pembeli'];
    $jumlah_kg = $_POST['jumlah_kg'];
    $harga_satuan = $_POST['harga_satuan'];

    mysqli_query($conn, "UPDATE penjualan 
        SET tanggal='$tanggal', id_pembeli='$id_pembeli', jumlah_kg='$jumlah_kg', harga_satuan='$harga_satuan' 
        WHERE id_penjualan=$id");
    header("Location: laporan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Penjualan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e0f7fa, #bbdefb);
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
        color: #1a237e;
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
        border-color: #1e88e5;
        box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.2);
    }
    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg,#1e3c72,#2a5298);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }
    button:hover {
        background: linear-gradient(135deg,#2a5298,#1e3c72);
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
        <h2>Edit Penjualan</h2>
        <form method="POST">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= $data['tanggal'] ?>" required>

            <label for="id_pembeli">ID Pembeli</label>
            <input type="number" name="id_pembeli" id="id_pembeli" value="<?= $data['id_pembeli'] ?>" required>

            <label for="jumlah_kg">Jumlah (kg)</label>
            <input type="number" step="0.01" name="jumlah_kg" id="jumlah_kg" value="<?= $data['jumlah_kg'] ?>" required>

            <label for="harga_satuan">Harga Per Kilo (Rp)</label>
            <input type="number" name="harga_satuan" id="harga_satuan" value="<?= $data['harga_satuan'] ?>" required>

            <button type="submit" name="update">💾 Update Data</button>
        </form>
        <a href="laporan.php" class="back">⬅ Kembali</a>
    </div>
</div>
</body>
</html>
