<?php
// File: classes/Dokter.php

namespace App;

// Beritahu file ini bahwa kita akan menggunakan Class User
use App\User;

// Gunakan 'extends User' untuk menjadikan Dokter sebagai anak dari User
class Dokter extends User {

    // Properti unik yang hanya dimiliki oleh Dokter
    public $spesialisasi;

    // Constructor untuk class Dokter
    public function __construct($iduser, $nama, $email, $spesialisasi) {
        // 1. Panggil constructor milik parent (User) terlebih dahulu
        //    untuk mengurus $iduser, $nama, dan $email.
        parent::__construct($iduser, $nama, $email);

        // 2. Setelah itu, baru urus properti spesifik milik Dokter.
        $this->spesialisasi = $spesialisasi;
    }

    // Method unik yang hanya bisa dilakukan oleh Dokter
    public function melakukanDiagnosa() {
        return "Dr. " . $this->nama . " sedang melakukan diagnosa sebagai seorang spesialis " . $this->spesialisasi . ".";
    }
}
?>