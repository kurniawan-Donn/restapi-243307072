<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "db_cloudpnm";

// Ubah $con menjadi $connect
$connect = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Gagal menghubungkan ke MySQL: " . mysqli_connect_error();
    die();
}
?>