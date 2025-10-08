<?php
$host = "localhost";
$user = "xiirpl3-39";
$pass = "0084708791";
$db   = "db_xiirpl3-39_2";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
session_start();
?>
