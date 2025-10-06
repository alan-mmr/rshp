<?php
// File: classes/User.php (Versi Inheritance)

namespace App;

// Beritahu file ini bahwa kita akan menggunakan Class Person
use App\Person;

// Gunakan 'extends Person' untuk menjadikan User sebagai anak dari Person
class User extends Person {

    // Properties '$iduser' dan '$nama' sudah tidak perlu ditulis lagi
    // karena sudah diwarisi dari Class Person.

    // Properti khusus untuk User
    public $email;
    private $password;

    // Constructor: Method spesial yang dijalankan saat object baru dibuat
    public function __construct($iduser, $nama, $email) {
        // 1. Panggil constructor milik parent (Person) terlebih dahulu
        //    untuk mengurus $iduser dan $nama.
        parent::__construct($iduser, $nama);

        // 2. Setelah itu, baru urus properti spesifik milik User.
        $this->email = $email;
    }
    // Method login
    public static function login($email, $password) {
        $database = new Database();
        $dbconn = $database->getConnection();
        $clean_email = $dbconn->real_escape_string($email);
        $query = "SELECT * FROM user WHERE email = '$clean_email'";
        $result = $dbconn->query($query);

        if ($result && $result->num_rows > 0) {
            $user_data = $result->fetch_assoc();
            if (password_verify($password, $user_data['password'])) {
                $iduser = $user_data['iduser'];
                $role_query = "SELECT r.nama_role FROM role_user ru JOIN role r ON ru.idrole = r.idrole WHERE ru.iduser = $iduser AND ru.status = 1";
                $role_result = $dbconn->query($role_query);
                $active_role = $role_result->fetch_assoc();
                $loggedInUser = [
                    'iduser' => $user_data['iduser'],
                    'nama' => $user_data['nama'],
                    'email' => $user_data['email'],
                    'role_aktif' => $active_role['nama_role']
                ];
                return $loggedInUser;
            }
        }
        return false;
    }

    // Method untuk mengambil semua user
    public static function getAllUsers() {
        $database = new Database();
        $dbconn = $database->getConnection();
        $query = "SELECT iduser, nama, email FROM user ORDER BY iduser ASC";
        $result = $dbconn->query($query);
        return $result;
    }

    // Method untuk menambah user baru
    public static function createUser($nama, $email, $password) {
        $database = new Database();
        $dbconn = $database->getConnection();
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $clean_nama = $dbconn->real_escape_string($nama);
        $clean_email = $dbconn->real_escape_string($email);
        $query = "INSERT INTO user (nama, email, password) VALUES ('$clean_nama', '$clean_email', '$hashed_password')";
        return $dbconn->query($query);
    }

    // Method untuk mencari satu user berdasarkan ID
    public static function findUserById($id) {
        $database = new Database();
        $dbconn = $database->getConnection();
        $query = "SELECT iduser, nama, email FROM user WHERE iduser = ?";
        $stmt = $dbconn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Method untuk mengubah nama user
    public static function updateUserName($id, $nama) {
        $database = new Database();
        $dbconn = $database->getConnection();
        $clean_nama = $dbconn->real_escape_string($nama);
        $query = "UPDATE user SET nama = ? WHERE iduser = ?";
        $stmt = $dbconn->prepare($query);
        $stmt->bind_param("si", $clean_nama, $id);
        return $stmt->execute();
    }

    // Method untuk mereset password user
    public static function resetPassword($id) {
        $database = new Database();
        $dbconn = $database->getConnection();
        $default_password = '123456';
        $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
        $query = "UPDATE user SET password = ? WHERE iduser = ?";
        $stmt = $dbconn->prepare($query);
        $stmt->bind_param("si", $hashed_password, $id);
        return $stmt->execute();
    }
}
?>