<?php
// Frog.php
require_once "animal.php";

class Frog extends Animal {
    // Method khusus untuk Frog
    public function jump() {
        echo "Jump : Hop Hop<br>";
    }
}
