<?php
// animal.php

class Animal {
    public $name;
    public $legs = 4; // Default property legs = 4
    public $cold_blooded = "no"; // Default property cold_blooded = no

    // Constructor hanya menerima argumen name
    public function __construct($name) {
        $this->name = $name;
    }
}
