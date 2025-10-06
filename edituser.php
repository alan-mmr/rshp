<?php
// edituser.php (Final OOP)

session_start();

require_once __DIR__ . '/vendor/autoload.php';
use App\User;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id_user_to_edit = $_GET['id'];
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Panggil method updateUserName tanpa $dbconn
    $success = User::updateUserName($id_user_to_edit, $_POST['nama']);
    if ($success) {
        header("Location: datauser.php");
        exit();
    } else {
        $error = "Gagal update nama.";
    }
}

// Panggil method findUserById tanpa $dbconn
$user_data = User::findUserById($id_user_to_edit);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div style="padding: 20px;">
        <h1>Edit User</h1>
        <p>Anda hanya dapat mengubah nama user.</p>
        <form action="edituser.php?id=<?php echo $id_user_to_edit; ?>" method="post">
            <p>Email: <?php echo htmlspecialchars($user_data['email']); ?> (tidak bisa diubah)</p>
            <p>Nama: <input type="text" name="nama" value="<?php echo htmlspecialchars($user_data['nama']); ?>" required></p>
            <p><input type="submit" value="Update Nama"></p>
        </form>
    </div>
</body>
</html>