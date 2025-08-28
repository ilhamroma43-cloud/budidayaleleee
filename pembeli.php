<?php
session_start();
include 'navbar.php';
include 'koneksi.php';

// Batasi akses hanya admin & user
if (!in_array($_SESSION['role'], ['admin', 'user'])) {
    header("Location: dashboard.php");
    exit;
}

// Ambil semua data pembeli
$pembeli = mysqli_query($conn, "SELECT * FROM pembeli ORDER BY id_pembeli DESC");

// Tambah data pembeli
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $total_kg = floatval($_POST['total_kg'] ?? 0);

    mysqli_query($conn, "INSERT INTO pembeli (nama, kontak, total_kg) VALUES ('$nama','$kontak','$total_kg')");
    header("Location: pembeli.php");
    exit;
}

// Hapus data pembeli
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli = $id");
    header("Location: pembeli.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembeli</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,rgb(185, 209, 243),rgb(176, 208, 238));
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        .card {
            background: #fff;
            padding: 30px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            color: #2a5298;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298, #1e3c72);
            transform: translateY(-2px);
        }

        .btn-danger {
            color: #fff;
            background: #e74c3c;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-danger:hover { background: #c0392b; }

        .btn-edit {
            color: #fff;
            background: #3498db;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-edit:hover { background: #2980b9; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 14px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8f9fc;
            color: #333;
            font-weight: 600;
        }

        tr:hover {
            background: #fafafa;
        }

        #form-tambah {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: #f9fbff;
            border-radius: 10px;
            border: 1px solid #dce3f0;
        }

        input {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 20px;
            background: #95a5a6;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-kembali:hover {
            background: #7f8c8d;
        }

        /* Responsive agar selalu di tengah */
        @media (max-width: 500px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
<div class="card">
    <div class="header">
        <h3>📋 Data Pembeli</h3>
        <button class="btn-primary" onclick="document.getElementById('form-tambah').style.display='block'">+ Tambah Data</button>
    </div>

    <!-- Form Tambah -->
    <div id="form-tambah">
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Pembeli" required>
            <input type="text" name="kontak" placeholder="Kontak">
            <input type="number" step="0.01" name="total_kg" placeholder="Total Kiloan (kg)" value="0">
            <button type="submit" name="tambah" class="btn-primary">Simpan</button>
        </form>
    </div>

    <!-- Tabel Data -->
    <table>
        <tr>
            <th>Nama</th>
            <th>Kontak</th>
            <th>Total Kiloan (kg)</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($pembeli)): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['kontak']) ?></td>
            <td><?= number_format($row['total_kg'],2) ?></td>
            <td>
                <a href="edit_pembeli.php?id=<?= $row['id_pembeli'] ?>" class="btn-edit">✏️ Edit</a>
                <a href="?hapus=<?= $row['id_pembeli'] ?>" class="btn-danger" onclick="return confirm('Yakin hapus data ini?')">🗑 Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn-kembali">⬅ Kembali</a>
</div>
</div>

</body>
</html>
