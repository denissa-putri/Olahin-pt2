<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $result = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM master_kategori ORDER BY nama_kategori ASC");
    $data   = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(['success' => true, 'data' => $data]);
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action      = isset($input['action'])      ? $input['action']                                         : '';
    $namaKat     = isset($input['nama_kategori']) ? mysqli_real_escape_string($conn, trim($input['nama_kategori'])) : '';
    $idKategori  = isset($input['id_kategori']) ? (int)$input['id_kategori']                               : 0;

    if ($action === 'create') {
        if (empty($namaKat)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Nama kategori wajib diisi.']);
            mysqli_close($conn);
            exit();
        }

        $check = mysqli_query($conn, "SELECT id_kategori FROM master_kategori WHERE nama_kategori = '$namaKat' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Kategori sudah ada.']);
            mysqli_close($conn);
            exit();
        }

        $result = mysqli_query($conn, "INSERT INTO master_kategori (nama_kategori) VALUES ('$namaKat')");
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil ditambahkan.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }

    } elseif ($action === 'update') {
        if ($idKategori <= 0 || empty($namaKat)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $result = mysqli_query($conn, "UPDATE master_kategori SET nama_kategori = '$namaKat' WHERE id_kategori = $idKategori");
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil diperbarui.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }

    } elseif ($action === 'delete') {
        if ($idKategori <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        mysqli_query($conn, "DELETE FROM master_kategori WHERE id_kategori = $idKategori");
        echo json_encode(['success' => true, 'message' => 'Kategori berhasil dihapus.']);

    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
    }

    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
mysqli_close($conn);
?>
