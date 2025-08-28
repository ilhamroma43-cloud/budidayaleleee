<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'] ?? 0;
if($id) {
    mysqli_query($conn, "DELETE FROM penjualan WHERE id_penjualan=$id");
}
header("Location: laporan.php");
