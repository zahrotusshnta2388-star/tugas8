<?php
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['username'] = $username;
        header("location:index.php");
    } else {
        echo "<script>alert('Login gagal! Username atau Password salah.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Guru</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ff99cc, #ffb6c1);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.login-container {
    width: 400px;
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
    text-align: center;
}
h2 {
    color: #ff1493;
}
input, button {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ff69b4;
    border-radius: 10px;
    font-size: 15px;
}
input {
    background: #fff0f6;
}
button {
    background: #ff69b4;
    color: white;
    cursor: pointer;
    border: none;
}
button:hover {
    background: #ff1493;
}
</style>
</head>
<body>
<div class="login-container">
    <h2>Login Guru</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">LOGIN</button>
    </form>
</div>
</body>
</html>

