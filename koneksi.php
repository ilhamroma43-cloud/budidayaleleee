<?php

$host = "localhost";      
$user = "root";           
$pass = "";              
$db   = "budidaya_lele"; 


$conn = mysqli_connect($host, $user, $pass, $db);


if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    
}
?>
