<?php
// login.php 

session_start();
require_once __DIR__ . '/vendor/autoload.php'; // Panggil autoloader

use App\User; // Beritahu kita akan pakai Class User

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Panggil method login tanpa $dbconn
    $loginResult = User::login($_POST['email'], $_POST['password']);

    if ($loginResult) {
        $_SESSION['user'] = $loginResult;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - RSHP Unair</title>
</head>
<body bgcolor="#f4f4f4" style="font-family: sans-serif;">
    <table width="100%" bgcolor="#003366" cellpadding="10">
        <tr>
            <td align="center">
                <img src="gambar/UNIVERSITAS-AIRLANGGA-scaled.jpg" width="500" style="background-color: white;">
                <font color="white">
                    <h1>Selamat Datang di Rumah Sakit Hewan Pendidikan (RSHP)</h1>
                    <h2>Universitas Airlangga</h2>
                </font>
            </td>
        </tr>
    </table>
    <table width="100%" bgcolor="#ffcc00" cellpadding="10">
        <tr align="center">
            <td width="20%"><a href="index.html">HOME</a></td>
            <td width="20%"><a href="struktur.html">STRUKTUR ORGANISASI</a></td>
            <td width="20%"><a href="layanan.html">LAYANAN & DOKTER</a></td>
            <td width="20%"><a href="visimisi.html">VISI & MISI</a></td>
            <td width="20%"><b><a href="login.php">LOGIN</a></b></td>
        </tr>
    </table>
    <br><br>
    
    <form action="login.php" method="post">
        <table width="30%" align="center" cellpadding="8" bgcolor="#ffffff" style="border: 1px solid #ccc;">
            <tr align="center">
                <td colspan="2"><h2>Silakan Masuk</h2></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="email" name="email" required style="width: 95%;"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password" required style="width: 95%;"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Login" style="padding: 5px 15px;"></td>
            </tr>
            <?php if (!empty($error)): ?>
                <tr><td colspan="2" align="center" style="color: red;"><?php echo $error; ?></td></tr>
            <?php endif; ?>
        </table>
    </form>
</body>
</html>
