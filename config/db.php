<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default Laragon kosong
$db   = 'db_kenangansenja';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    if (php_sapi_name() !== 'cli' && str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/')) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
        exit;
    }
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');