<?php
// koneksi.php
$host = 'localhost';
$user = 'root';// Ganti dengan username database kamu
$pass = ''; // Ganti dengan password database kamu
$db_name = 'onezzraa_coffee';

$koneksi = new mysqli($host, $user, $pass, $db_name);

if ($koneksi->connect_error) {
    die("koneksi gagal:" .$koneksi->connect_error);
}

//Data Admin Sederhana (untuk keperluan tutorial)
//DI LINGKUNGAN PRODUKSI, GUNAKAN TABEL USER DAN HASHING PASSWORD!
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', '12042009'); // Ganti dengan password yang lebih kuat!
?>