<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "pendaftaran_mahasiswa";

$db = new mysqli($server, $username, $password, $database);

// Gaya Object-Oriented
if ($db->connect_error) {
    die("Gagal terhubung ke database" . $db->connect_error);
}

// Gaya Procedural
// $db = mysqli_connect($server, $username, $password, $database);

// if (!$db) {
//     die("Gagal terhubung ke database: " . mysqli_connect_error());
// }