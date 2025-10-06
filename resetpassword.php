<?php
// resetpassword.php (Final OOP)

session_start();

require_once __DIR__ . '/vendor/autoload.php';
use App\User;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    // Panggil method resetPassword tanpa $dbconn
    User::resetPassword($_GET['id']);
}

header("Location: datauser.php");
exit();
?>