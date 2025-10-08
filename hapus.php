<?php
include "koneksi.php";
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM guru WHERE id_guru='$id'");
header("location:index.php");
?>

