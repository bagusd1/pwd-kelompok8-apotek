<?php

$host       = "localhost";
$username   = "root";
$password   = "";
$database   = "db_apotek";

$koneksi    = mysqli_connect($host, $username, $password, $database);

if(!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}

mysqli_set_charset($koneksi, "utf8mb4");