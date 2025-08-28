<?php
session_start();
include 'navbar.php';
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);
    $id_user = 1; // Sesuaikan dengan user login (sementara statis)

    mysqli_query($conn, "INSERT INTO pengeluaran (tanggal,keterangan,nominal,id_user) 
    VALUES ('$tanggal','$keterangan','$nominal','$id_user')");
    header("Location: pengeluaran.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Pengeluaran</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:rgb(162, 198, 235);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 550px;
            margin: 50px auto;
            background: #fff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #34495e;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="date"]:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 5px rgba(52,152,219,0.3);
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #2980b9, #1f6690);
            transform: scale(1.03);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            border-radius: 8px;
            background:rgb(184, 218, 241);
            color: #2c3e50;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #95a5a6;
            color: #fff;
        }
    </style>
    <script>
        function formatRupiah(angka, prefix){
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if(ribuan){
                var separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? prefix + rupiah : '');
        }

        document.addEventListener("DOMContentLoaded", function(){
            var nominalInput = document.getElementById('nominal');
            nominalInput.addEventListener('keyup', function(){
                this.value = formatRupiah(this.value, 'Rp ');
            });
        });
    </script>
</head>
<body>

<div class="container">
    <h2>Form Pengeluaran</h2>
    <form method="POST">
        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan" placeholder="Isi keterangan pengeluaran" required>

        <label>Nominal</label>
        <input type="text" id="nominal" name="nominal" placeholder="Rp 0" required>

        <button type="submit">💾 Simpan</button>
    
</div>

</body>
</html>
