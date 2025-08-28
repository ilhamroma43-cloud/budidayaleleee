<?php
// Mulai session jika belum aktif
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? '';
?>

<!-- Import Font & Icon -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Sidebar Container */
.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #1e3c72, #2a5298);
    padding: 20px;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    position: fixed;
    top: 0;
    left: 0;
    box-shadow: 4px 0 12px rgba(0,0,0,0.2);
}

/* Judul */
.sidebar h2 {
    color: #fff;
    margin-bottom: 30px;
    font-size: 20px;
    font-weight: 600;
    text-align: center;
}
.sidebar h2 .lele-icon {
    margin-right: 8px;
    color:rgb(255, 255, 255);
}

/* Link Menu */
.sidebar a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 10px;
    margin: 8px 0;
    font-size: 15px;
    font-weight: 500;
    transition: background 0.3s, transform 0.2s;
}
.sidebar a i {
    margin-right: 10px;
}
.sidebar a:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateX(5px);
}

/* Menu aktif */
.sidebar a.active {
    background: rgba(255, 255, 255, 0.3);
    font-weight: 600;
}

/* Tombol Logout */
.sidebar a.logout {
    background: linear-gradient(135deg, #ff6a00, #ff9a3d);
    margin-top: 20px;
    font-weight: 600;
}
.sidebar a.logout:hover {
    background: linear-gradient(135deg, #ff9a3d, #ff6a00);
}
</style>

<div class="sidebar">
    <h2><i class="fa-solid fa-fish lele-icon"></i> Budidaya Lele</h2>

    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <?php if($role === 'user'): ?>
        <a href="pembeli.php" class="<?= basename($_SERVER['PHP_SELF'])=='pembeli.php'?'active':'' ?>">
            <i class="fa-solid fa-user-plus"></i> Tambah Data Pembeli
        </a>
    <?php endif; ?>

    <?php if($role === 'admin'): ?>
        <a href="pembeli.php" class="<?= basename($_SERVER['PHP_SELF'])=='pembeli.php'?'active':'' ?>">
            <i class="fa-solid fa-users"></i> Data Pembeli
        </a>
        <a href="penjualan.php" class="<?= basename($_SERVER['PHP_SELF'])=='penjualan.php'?'active':'' ?>">
            <i class="fa-solid fa-cart-shopping"></i> Penjualan
        </a>
        <a href="pengeluaran.php" class="<?= basename($_SERVER['PHP_SELF'])=='pengeluaran.php'?'active':'' ?>">
            <i class="fa-solid fa-wallet"></i> Pengeluaran
        </a>
        <a href="laporan.php" class="<?= basename($_SERVER['PHP_SELF'])=='laporan.php'?'active':'' ?>">
            <i class="fa-solid fa-file-lines"></i> Laporan
        </a>
    <?php endif; ?>

    <a href="logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>
