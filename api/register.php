<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
    exit();
}

$data     = json_decode(file_get_contents('php://input'), true);
$nama     = isset($data['nama'])     ? trim($data['nama'])     : '';
$email    = isset($data['email'])    ? trim($data['email'])    : '';
$password = isset($data['password']) ? trim($data['password']) : '';

if (empty($nama) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
    exit();
}

require_once __DIR__ . '/db.php';

$emailSafe = mysqli_real_escape_string($conn, $email);
$namaSafe  = mysqli_real_escape_string($conn, $nama);
$check     = mysqli_query($conn, "SELECT id_user FROM users WHERE email = '$emailSafe' LIMIT 1");

if (mysqli_num_rows($check) > 0) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'Email sudah digunakan.']);
    mysqli_close($conn);
    exit();
}

$hashedPass = password_hash($password, PASSWORD_DEFAULT);
$result     = mysqli_query($conn, "INSERT INTO users (username, email, password, role) VALUES ('$namaSafe', '$emailSafe', '$hashedPass', 'user')");

if ($result) {
    echo json_encode(['success' => true, 'message' => 'Registrasi berhasil. Silakan login.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal mendaftar: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
