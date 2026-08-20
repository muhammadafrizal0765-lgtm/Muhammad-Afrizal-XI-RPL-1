<?php
// index.php

// Import semua file class yang dibutuhkan
require_once "animal.php";
require_once "Frog.php";
require_once "Ape.php";

// --- RELEASE 0 ---
$sheep = new Animal("shaun");

echo "Name : " . $sheep->name . "<br>"; // "shaun"
echo "legs : " . $sheep->legs . "<br>"; // 4
echo "cold blooded : " . $sheep->cold_blooded . "<br><br>"; // "no"


// --- RELEASE 1 ---

// Instance untuk Ape (kera sakti)
$sungokong = new Ape("kera sakti");

echo "Name : " . $sungokong->name . "<br>";
echo "legs : " . $sungokong->legs . "<br>"; // Otomatis keluar 2
echo "cold blooded : " . $sungokong->cold_blooded . "<br>";
$sungokong->yell(); // "Auooo"
echo "<br>";

// Instance untuk Frog (buduk)
$kodok = new Frog("buduk");

echo "Name : " . $kodok->name . "<br>";
echo "legs : " . $kodok->legs . "<br>"; // Otomatis keluar 4
echo "cold blooded : " . $kodok->cold_blooded . "<br>";
$kodok->jump(); // "Hop Hop"
