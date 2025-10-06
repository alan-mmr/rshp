<?php
// File: classes/Database.php

namespace App;
use mysqli;
use Exception;

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database_name = "kuliah_wf_2025";
    
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database_name);
            $this->conn->set_charset("utf8mb4");
        } catch(Exception $e) {
            echo "Koneksi database gagal: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>