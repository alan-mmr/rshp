
<?php
// manajemenrole.php
session_start();
include_once 'database/dbconnection.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT u.iduser, u.nama, r.nama_role, ru.status 
          FROM user u
          LEFT JOIN role_user ru ON u.iduser = ru.iduser
          LEFT JOIN role r ON ru.idrole = r.idrole
          ORDER BY u.iduser";
$result = $dbconn->query($query);

$users_with_roles = [];
while ($row = $result->fetch_assoc()) {
    $iduser = $row['iduser'];
    if (!array_key_exists($iduser, $users_with_roles)) {
        $users_with_roles[$iduser] = [
            'iduser' => $iduser,
            'nama' => $row['nama'],
            'roles' => []
        ];
    }
    if ($row['nama_role']) {
        $users_with_roles[$iduser]['roles'][] = [
            'nama_role' => $row['nama_role'],
            'status' => $row['status']
        ];
    }
}
?>

