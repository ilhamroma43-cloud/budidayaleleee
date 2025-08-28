<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

// Jika tidak ada username di session -> harus login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Kalau id_user belum ada di session, coba ambil dari tabel users berdasarkan username
if (!isset($_SESSION['id_user'])) {
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $q = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username' LIMIT 1");
    if ($q && mysqli_num_rows($q) == 1) {
        $r = mysqli_fetch_assoc($q);
        $_SESSION['id_user'] = $r['id_user'];
    } else {
        // kalau tetap tidak ketemu, redirect ke login
        header("Location: login.php");
        exit;
    }
}

$id_user = $_SESSION['id_user'];

// Ambil daftar pembeli untuk dropdown
$pembeli_result = mysqli_query($conn, "SELECT * FROM pembeli ORDER BY nama ASC");

$error = '';

// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ambil & sanitize input
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal'] ?? '');
    $id_pembeli = intval($_POST['id_pembeli'] ?? 0);
    // terima decimal dengan koma atau titik
    $jumlah_kg = str_replace(',', '.', ($_POST['jumlah_kg'] ?? '0'));
    $jumlah_kg = floatval($jumlah_kg);

    // bersihkan format rupiah dari input (hapus non-digit)
    $harga_raw = $_POST['harga_satuan'] ?? '';
    $harga_digits = preg_replace('/[^\d]/', '', $harga_raw);
    $harga_satuan = $harga_digits === '' ? 0 : floatval($harga_digits);

    $total = $jumlah_kg * $harga_satuan;

    // validasi sederhana
    if (!$tanggal || $id_pembeli <= 0) {
        $error = "Tanggal dan Pembeli harus dipilih.";
    } else {
        // insert ke tabel penjualan sesuai struktur: jumlah_kg, harga_satuan, total, id_pembeli, id_user
        $sql = "INSERT INTO penjualan (tanggal, jumlah_kg, harga_satuan, total, id_pembeli, id_user)
                VALUES ('$tanggal', '$jumlah_kg', '$harga_satuan', '$total', $id_pembeli, $id_user)";
        if (mysqli_query($conn, $sql)) {
            // redirect ke halaman list penjualan (penjualan.php)
            header("Location: penjualan.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Form Penjualan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body { font-family:'Poppins',sans-serif; background: linear-gradient(135deg,#e0f2f1,#bbdefb); margin:0; color:#222; }
    .container { max-width:780px; margin:80px auto; padding:20px; }
    .card { background:#fff; padding:28px; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.08); }
    h2 { text-align:center; color:#173e7a; margin:0 0 18px; font-weight:600; }
    label { display:block; margin-top:12px; color:#334; font-weight:500; }
    select, input { width:100%; padding:12px 14px; border:1px solid #d7dbe3; border-radius:10px; font-size:14px; margin-top:6px; }
    input:focus, select:focus { outline:none; box-shadow:0 0 0 4px rgba(30,136,229,0.12); border-color:#1e88e5; }
    .row { display:flex; gap:12px; }
    .row .col { flex:1; }
    button.submit { width:100%; padding:14px; margin-top:18px; background:linear-gradient(135deg,#1e3c72,#2a5298); color:#fff; border:none; border-radius:12px; font-weight:600; cursor:pointer; }
    a.back { display:inline-block; margin-top:12px; text-decoration:none; background:linear-gradient(135deg,#ff6a00,#ff9a3d); color:#fff; padding:10px 14px; border-radius:10px; }
    .error { margin:12px 0; padding:10px; background:#ffecec; color:#b71c1c; border-radius:8px; }
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <form method="POST" novalidate>
            <h2>Form Penjualan</h2>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= date('Y-m-d') ?>" required>

            <label for="id_pembeli">Nama Pembeli</label>
            <select name="id_pembeli" id="id_pembeli" onchange="isiKiloan()" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php
                // reset pointer in case pembeli_result was used earlier
                if ($pembeli_result) {
                    mysqli_data_seek($pembeli_result, 0);
                }
                while ($row = mysqli_fetch_assoc($pembeli_result)):
                ?>
                    <option value="<?= (int)$row['id_pembeli'] ?>" data-kiloan="<?= htmlspecialchars($row['total_kg']) ?>">
                        <?= htmlspecialchars($row['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <div class="row">
                <div class="col">
                    <label for="jumlah_kg">Jumlah (Kg)</label>
                    <input type="number" step="0.01" name="jumlah_kg" id="jumlah_kg" placeholder="Masukkan jumlah kilo" required>
                </div>

                <div class="col">
                    <label for="harga_satuan">Harga Satuan (Rp)</label>
                    <input type="text" name="harga_satuan" id="harga_satuan" placeholder="Rp 0" required>
                </div>
            </div>

            <button type="submit" class="submit">💾 Simpan Data</button>
            <a href="dashboard.php" class="back">⬅ Kembali ke Dashboard</a>
        </form>
    </div>
</div>

<script>
/* isi otomatis jumlah kiloan dari atribut data-kiloan saat memilih pembeli */
function isiKiloan(){
    var sel = document.getElementById('id_pembeli');
    var opt = sel.options[sel.selectedIndex];
    var kilo = opt ? opt.getAttribute('data-kiloan') : '';
    document.getElementById('jumlah_kg').value = kilo !== null ? kilo : '';
}

/* format harga input jadi Rp xxx.xxx (visual only) */
var hargaInput = document.getElementById('harga_satuan');
hargaInput.addEventListener('input', function(e){
    var cursorPos = this.selectionStart;
    var v = this.value.replace(/[^\d]/g, '');
    if (!v) { this.value = ''; return; }
    // format number
    var formatted = new Intl.NumberFormat('id-ID').format(parseInt(v,10));
    this.value = 'Rp ' + formatted;
    // try to preserve caret roughly
    // set cursor at end (simple and safe)
});
</script>
</body>
</html>
