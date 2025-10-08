<?php
include "koneksi.php";
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM guru WHERE id_guru='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_guru'];
    $nip    = $_POST['nip'];
    $mapel  = $_POST['mapel'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($koneksi, "UPDATE guru SET 
        nama_guru='$nama', nip='$nip', mapel='$mapel', alamat='$alamat', no_hp='$no_hp' 
        WHERE id_guru='$id'");
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Guru</title>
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
<h2>Ubah Data Guru</h2>
<form method="POST">
    <input type="text" name="nama_guru" value="<?= $d['nama_guru']; ?>" required><br>
    <input type="text" name="nip" value="<?= $d['nip']; ?>"><br>
    <input type="text" name="mapel" value="<?= $d['mapel']; ?>"><br>
    <input type="text" name="alamat" value="<?= $d['alamat']; ?>"><br>
    <input type="text" name="no_hp" value="<?= $d['no_hp']; ?>"><br>
    <button type="submit" name="update">Update</button>
    <a href="index.php">Kembali</a>
</form>
</div>
</body>
</html>

