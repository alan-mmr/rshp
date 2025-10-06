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
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Role</title>
    <style>
        .content { padding: 20px; } .styled-table { border-collapse: collapse; margin-top: 20px; font-size: 0.9em; width: 100%; } .styled-table thead tr { background-color: #003366; color: #ffffff; text-align: left; } .styled-table th, .styled-table td { padding: 12px 15px; } .styled-table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .btn { padding: 8px 12px; color: white; text-decoration: none; border-radius: 5px; font-size: 0.9em; } .btn-add { background-color: #28a745; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="content">
        <h1>Manajemen Role User</h1>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users_with_roles as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['iduser']); ?></td>
                    <td><?php echo htmlspecialchars($user['nama']); ?></td>
                    <td>
                        <?php 
                        if (empty($user['roles'])) {
                            echo '<i>Tidak punya role</i>';
                        } else {
                            foreach ($user['roles'] as $role) {
                                $status = $role['status'] == 1 ? '(Aktif)' : '(Non-Aktif)';
                                echo htmlspecialchars($role['nama_role']) . ' ' . $status . '<br>';
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <a href="#" class="btn btn-add">Tambah Role</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>