<?php
// datauser.php 

session_start();
require_once __DIR__ . '/vendor/autoload.php';

use App\User;
use App\Dokter;
use App\Database;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// 1. Ambil semua data user, termasuk role dan spesialisasi
$database = new Database();
$dbconn = $database->getConnection();
$query = "SELECT u.iduser, u.nama, u.email, u.spesialisasi, r.nama_role 
          FROM user u 
          LEFT JOIN role_user ru ON u.iduser = ru.iduser AND ru.status = 1 
          LEFT JOIN role r ON ru.idrole = r.idrole 
          ORDER BY u.iduser ASC";
$result = $dbconn->query($query);

// 2. Siapkan array kosong untuk menampung object-object user
$list_user_objects = [];

// 3. Looping data mentah dan ubah menjadi object yang sesuai
while ($row = $result->fetch_assoc()) {
    // Cek apakah 'nama_role' ada, jika tidak, beri nilai default
    $role = isset($row['nama_role']) ? $row['nama_role'] : 'User';
    
    // Cek apakah 'spesialisasi' ada, jika tidak, beri nilai kosong
    $spesialisasi = isset($row['spesialisasi']) ? $row['spesialisasi'] : '';

    // Periksa role, lalu buat object yang sesuai
    if ($role === 'Dokter') {
        // Jika rolenya Dokter, buat object Dokter
        $list_user_objects[] = new Dokter($row['iduser'], $row['nama'], $row['email'], $spesialisasi);
    } else {
        // Jika bukan, buat object User biasa
        $list_user_objects[] = new User($row['iduser'], $row['nama'], $row['email']);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen User</title>
    <style>
        .content { padding: 20px; } .styled-table { border-collapse: collapse; margin-top: 20px; font-size: 0.9em; width: 100%; } .styled-table thead tr { background-color: #003366; color: #ffffff; text-align: left; } .styled-table th, .styled-table td { padding: 12px 15px; } .styled-table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .btn { padding: 8px 12px; color: white; text-decoration: none; border-radius: 5px; font-size: 0.9em; } .btn-add { background-color: #28a745; } .btn-edit { background-color: #ffc107; color: black; margin-right: 5px;} .btn-reset { background-color: #17a2b8; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="content">
        <h1>Manajemen Data User</h1>
        <p><a href="tambahuser.php" class="btn btn-add">Tambah User</a></p>
        
        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Info Tambahan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_user_objects as $user_obj): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user_obj->iduser); ?></td>
                    <td><?php echo htmlspecialchars($user_obj->nama); ?></td>
                    <td><?php echo htmlspecialchars($user_obj->email); ?></td>
                    <td>
                        <?php 
                        if ($user_obj instanceof Dokter) {
                            echo "Spesialisasi: " . htmlspecialchars($user_obj->spesialisasi);
                        } else {
                            echo "-";
                        }
                        ?>
                    </td>
                    <td>
                        <a href="edituser.php?id=<?php echo $user_obj->iduser; ?>" class="btn btn-edit">Edit</a>
                        <a href="resetpassword.php?id=<?php echo $user_obj->iduser; ?>" class="btn btn-reset" onclick="return confirm('Anda yakin ingin mereset password user ini?');">Reset Password</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>