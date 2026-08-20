<?php
// Ape.php
require_once "animal.php";

class Ape extends Animal {
    // Constructor di-override untuk mengubah nilai default legs menjadi 2
    public function __construct($name) {
        parent::__construct($name);
        $this->legs = 2; // Kera berkaki 2
    }

    // Method khusus untuk Ape
    public function yell() {
        echo "Yell : Auooo<br>";
    }
}
