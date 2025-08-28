<?php
session_start();
include 'navbar.php';
include 'koneksi.php';

// Batasi akses hanya admin & user
if (!in_array($_SESSION['role'], ['admin', 'user'])) {
    header("Location: dashboard.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: pembeli.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data pembeli
$result = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli = $id");
$pembeli = mysqli_fetch_assoc($result);

if (!$pembeli) {
    echo "Data pembeli tidak ditemukan!";
    exit;
}

// Update data pembeli
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $total_kg = floatval($_POST['total_kg'] ?? 0);

    mysqli_query($conn, "UPDATE pembeli 
                         SET nama='$nama', kontak='$kontak', total_kg='$total_kg' 
                         WHERE id_pembeli=$id");
    header("Location: pembeli.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pembeli</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#eef2f7; margin:0; padding:0; }
        .container { max-width:600px; margin:60px auto; padding:25px; }
        .card {
            background:#fff; 
            padding:25px; 
            border-radius:12px; 
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            transition:0.3s;
        }
        .card:hover { box-shadow:0 6px 16px rgba(0,0,0,0.15); }
        h3 { text-align:center; margin:0 0 20px; color:#333; font-size:22px; }
        label { font-weight:600; margin-top:12px; display:block; color:#444; }
        input {
            width:100%; padding:10px; margin-top:6px;
            border:1px solid #ccc; border-radius:6px; font-size:15px;
            transition:0.3s;
        }
        input:focus { border-color:#007bff; outline:none; box-shadow:0 0 4px rgba(0,123,255,0.3); }
        .btn {
            display:inline-block; text-align:center;
            width:100%; padding:12px; margin-top:20px;
            background:linear-gradient(90deg, #007bff, #0056b3);
            color:white; border:none; border-radius:8px; cursor:pointer;
            font-size:15px; font-weight:600; letter-spacing:0.5px;
            transition:0.3s;
        }
        .btn:hover { background:linear-gradient(90deg, #0056b3, #00408d); }
        .back {
            display:block; margin-top:15px; text-align:center;
            text-decoration:none; color:#555; font-size:14px;
            transition:0.3s;
        }
        .back:hover { color:#007bff; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3>Edit Data Pembeli</h3>
        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($pembeli['nama']) ?>" required>
            
            <label>Kontak</label>
            <input type="text" name="kontak" value="<?= htmlspecialchars($pembeli['kontak']) ?>">

            <label>Total Kiloan (kg)</label>
            <input type="number" step="0.01" name="total_kg" value="<?= htmlspecialchars($pembeli['total_kg']) ?>">

            <button type="submit" name="update" class="btn">💾 Simpan Perubahan</button>
        </form>
        <a href="pembeli.php" class="back">← Kembali ke Data Pembeli</a>
    </div>
</div>

</body>
</html>
