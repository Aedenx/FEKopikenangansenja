<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'db_kenangansenja';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Koneksi database lokal gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');