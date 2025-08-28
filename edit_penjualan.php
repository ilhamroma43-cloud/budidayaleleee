<?php
session_start();
include 'koneksi.php';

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

    mysqli_query($conn, "UPDATE penjualan SET tanggal='$tanggal', id_pembeli='$id_pembeli', jumlah_kg='$jumlah_kg', harga_satuan='$harga_satuan' WHERE id_penjualan=$id");
    header("Location: laporan.php");
}
?>
<form method="POST">
    Tanggal: <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br>
    ID Pembeli: <input type="number" name="id_pembeli" value="<?= $data['id_pembeli'] ?>" required><br>
    Jumlah (kg): <input type="number" step="0.01" name="jumlah_kg" value="<?= $data['jumlah_kg'] ?>" required><br>
    Harga Satuan: <input type="number" name="harga_satuan" value="<?= $data['harga_satuan'] ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>
