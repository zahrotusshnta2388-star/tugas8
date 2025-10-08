<?php
include "koneksi.php";
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Guru</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffb6c1, #ff99cc);
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(255,105,180,0.3);
    text-align: center;
}
h2 {
    color: #ff1493;
}
a.btn, .btn-logout {
    text-decoration: none;
    background: #ff69b4;
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    margin: 5px;
    display: inline-block;
}
.btn-logout { background: #ff0066; }
a.btn:hover, .btn-logout:hover { background: #ff1493; }

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ffb6c1;
    padding: 10px;
    text-align: center;
}
th {
    background: #ff69b4;
    color: white;
}
a.btn-edit, a.btn-del {
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 6px;
    color: white;
}
a.btn-edit { background: #ff80bf; }
a.btn-del { background: #ff4da6; }
</style>
</head>
<body>
<div class="container">
    <h2>Data Guru</h2>
    <a href="tambah.php" class="btn">+ Tambah Guru</a>
    <a href="logout.php" class="btn-logout">Logout</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>NIP</th>
            <th>Mapel</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM guru");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_guru']; ?></td>
            <td><?= $d['nip']; ?></td>
            <td><?= $d['mapel']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['no_hp']; ?></td>
            <td>
                <a href="ubah.php?id=<?= $d['id_guru']; ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $d['id_guru']; ?>" onclick="return confirm('Yakin hapus?')" class="btn-del">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

