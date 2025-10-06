<?php
// dashboard.php
session_start();


//pengaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Ambil data user dari session
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <?php include 'menu.php'; // Memanggil navbar ?>

    <div style="padding: 20px;">
        <h1>Selamat Datang di Halaman Admin</h1>
        <p>
            Anda login sebagai 
            <strong><?php echo htmlspecialchars($_SESSION['user']['role_aktif']); ?></strong>.
        </p>
        <p>Silakan kelola data melalui menu "Data Master" di atas.</p>
    </div>
</body>
</html>