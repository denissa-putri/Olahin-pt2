<?php
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'olahin2';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal: ' . mysqli_connect_error()]);
    exit();
}

mysqli_set_charset($conn, 'utf8mb4');
?>
