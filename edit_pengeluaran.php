<?php
session_start();
include 'koneksi.php';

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

    mysqli_query($conn, "UPDATE pengeluaran SET tanggal='$tanggal', keterangan='$keterangan', nominal='$nominal' WHERE id_pengeluaran=$id");
    header("Location: laporan.php");
}
?>
<form method="POST">
    Tanggal: <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br>
    Keterangan: <input type="text" name="keterangan" value="<?= $data['keterangan'] ?>" required><br>
    Nominal: <input type="number" name="nominal" value="<?= $data['nominal'] ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>
