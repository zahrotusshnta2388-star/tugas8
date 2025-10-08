<?php
include "koneksi.php";
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_guru'];
    $nip    = $_POST['nip'];
    $mapel  = $_POST['mapel'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($koneksi, "INSERT INTO guru VALUES('', '$nama', '$nip', '$mapel', '$alamat', '$no_hp')");
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Guru</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffb6c1, #ff99cc);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    width: 400px;
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(255,105,180,0.3);
    text-align: center;
}
h2 { color: #ff1493; }
input, button, a {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 10px;
    border: 1px solid #ff69b4;
}
input { background: #fff0f6; }
button, a {
    text-decoration: none;
    background: #ff69b4;
    color: white;
    border: none;
    cursor: pointer;
}
a { display: inline-block; }
button:hover, a:hover { background: #ff1493; }
</style>
</head>
<body>
<div class="container">
<h2>Tambah Guru</h2>
<form method="POST">
    <input type="text" name="nama_guru" placeholder="Nama Guru" required><br>
    <input type="text" name="nip" placeholder="NIP"><br>
    <input type="text" name="mapel" placeholder="Mata Pelajaran"><br>
    <input type="text" name="alamat" placeholder="Alamat"><br>
    <input type="text" name="no_hp" placeholder="No HP"><br>
    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php">Kembali</a>
</form>
</div>
</body>
</html>

