<?php
// tambahuser.php (Final OOP)

session_start();

require_once __DIR__ . '/vendor/autoload.php';
use App\User;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if ($_POST['password'] !== $_POST['retype_password']) {
        $error = "Password dan Retype Password tidak cocok!";
    } else {
        // Panggil method createUser tanpa $dbconn
        $success = User::createUser($_POST['nama'], $_POST['email'], $_POST['password']);

        if ($success) {
            header("Location: datauser.php");
            exit();
        } else {
            $error = "Gagal menambahkan user baru. Email mungkin sudah terdaftar.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah User Baru</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div style="padding: 20px;">
        <h1>Tambah User Baru</h1>
        <?php if($error): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="tambahuser.php" method="post">
            <p>Nama: <input type="text" name="nama" required></p>
            <p>Email: <input type="email" name="email" required></p>
            <p>Password: <input type="password" name="password" required></p>
            <p>Retype Password: <input type="password" name="retype_password" required></p>