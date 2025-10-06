<?php
// File: classes/Person.php

namespace App;

class Person {
    // Properties dasar yang dimiliki semua "orang"
    public $id;
    public $nama;

    // Constructor untuk class Person
    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    // Method dasar yang bisa dimiliki semua orang
    public function perkenalkanDiri() {
        return "Halo, nama saya adalah " . $this->nama;
    }
}
?>