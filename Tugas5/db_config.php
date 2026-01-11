<?php
$host = "localhost";
$user = "root";      // default XAMPP
$pass = "";          // isi jika ada password
$db   = "sig_db";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
?>
