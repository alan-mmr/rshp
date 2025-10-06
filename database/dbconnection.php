<?php
// jembatannya ini geus
// File: database/dbconnection.php

$host = "localhost";
$username = "root";
$password = "";
$database_name = "kuliah_wf_2025";

$dbconn = new mysqli($host, $username, $password, $database_name);

if ($dbconn->connect_error) {
    die("Koneksi Gagal: " . $dbconn->connect_error);
}
?>