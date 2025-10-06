<?php
// datamaster.php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Master</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div style="padding: 20px;">
        <h1>Pilihan Data Master</h1>
        <ul>
            <li><h3><a href="datauser.php">Manajemen User</a></h3></li>
            <li><h3><a href="manajemenrole.php">Manajemen Role</a></h3></li>
        </ul>
    </div>
</body>
</html>