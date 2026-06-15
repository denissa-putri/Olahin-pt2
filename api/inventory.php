<?php
header('Content-Type: application/json');
/** @var mysqli $conn */


require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $result = mysqli_query($conn, "SELECT id_stok AS id, nama_bahan_custom AS ingredient_name, kategori_custom AS category, kuantitas AS quantity, tanggal_kadaluarsa AS expiry_date, DATEDIFF(tanggal_kadaluarsa, CURDATE()) AS days_left FROM stok_user WHERE id_user = $userId ORDER BY tanggal_kadaluarsa ASC");
    $data   = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode($data);
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $input    = json_decode(file_get_contents('php://input'), true);
    $name     = isset($input['ingredient_name']) ? mysqli_real_escape_string($conn, trim($input['ingredient_name'])) : '';
    $category = isset($input['category'])        ? mysqli_real_escape_string($conn, trim($input['category']))        : 'Umum';
    $quantity = isset($input['quantity'])        ? mysqli_real_escape_string($conn, trim($input['quantity']))        : '';
    $expiry   = isset($input['expiry_date'])     ? mysqli_real_escape_string($conn, trim($input['expiry_date']))     : '';

    if (empty($name) || empty($quantity) || empty($expiry)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
        mysqli_close($conn);
        exit();
    }

    $result = mysqli_query($conn, "INSERT INTO stok_user (id_user, nama_bahan_custom, kategori_custom, kuantitas, tanggal_kadaluarsa) VALUES ($userId, '$name', '$category', '$quantity', '$expiry')");

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Bahan berhasil ditambahkan ke kulkas.']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . mysqli_error($conn)]);
    }
    mysqli_close($conn);
    exit();
}

if ($method === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id    = isset($input['id']) ? (int)$input['id'] : 0;

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
        mysqli_close($conn);
        exit();
    }

    $check = mysqli_query($conn, "SELECT id_stok FROM stok_user WHERE id_stok = $id AND id_user = $userId");
    if (mysqli_num_rows($check) === 0) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
        mysqli_close($conn);
        exit();
    }

    mysqli_query($conn, "DELETE FROM stok_user WHERE id_stok = $id");
    echo json_encode(['success' => true, 'message' => 'Bahan berhasil dihapus dari kulkas.']);
    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
mysqli_close($conn);
?>
