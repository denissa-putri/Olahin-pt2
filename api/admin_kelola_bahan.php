<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $result = mysqli_query($conn, "SELECT mb.id_bahan, mb.nama_bahan, mb.satuan_terkecil, mb.harga_estimasi, kb.id_kategori, kb.nama_kategori FROM master_bahan mb LEFT JOIN master_kategori kb ON mb.id_kategori = kb.id_kategori ORDER BY mb.id_bahan DESC");
    $data   = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(['success' => true, 'data' => $data]);
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action      = isset($input['action'])         ? $input['action']                                                              : '';
    $nama        = isset($input['nama_bahan'])     ? mysqli_real_escape_string($conn, trim($input['nama_bahan']))                  : '';
    $idKategori  = isset($input['id_kategori'])    ? (int)$input['id_kategori']                                                    : 0;
    $satuan      = isset($input['satuan_terkecil']) ? mysqli_real_escape_string($conn, trim($input['satuan_terkecil']))            : 'Pcs';
    $harga       = isset($input['harga_estimasi']) ? (float)$input['harga_estimasi']                                               : 0;

    if (empty($nama) || $idKategori <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nama bahan dan kategori wajib diisi.']);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'create') {
        $result = mysqli_query($conn, "INSERT INTO master_bahan (nama_bahan, id_kategori, satuan_terkecil, harga_estimasi) VALUES ('$nama', $idKategori, '$satuan', $harga)");
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Bahan berhasil ditambahkan.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }

    } elseif ($action === 'update') {
        $idBahan = isset($input['id_bahan']) ? (int)$input['id_bahan'] : 0;
        if ($idBahan <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID bahan tidak valid.']);
            mysqli_close($conn);
            exit();
        }
        $result = mysqli_query($conn, "UPDATE master_bahan SET nama_bahan = '$nama', id_kategori = $idKategori, satuan_terkecil = '$satuan', harga_estimasi = $harga WHERE id_bahan = $idBahan");
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Bahan berhasil diperbarui.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }

    } elseif ($action === 'delete') {
        $idBahan = isset($input['id_bahan']) ? (int)$input['id_bahan'] : 0;
        if ($idBahan <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            mysqli_close($conn);
            exit();
        }
        mysqli_query($conn, "DELETE FROM master_bahan WHERE id_bahan = $idBahan");
        echo json_encode(['success' => true, 'message' => 'Bahan berhasil dihapus.']);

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
