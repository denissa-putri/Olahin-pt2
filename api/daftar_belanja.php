<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $stmt = mysqli_prepare($conn, "SELECT db.id_belanja, db.id_bahan, db.jumlah_kurang, db.status_beli, mb.nama_bahan, mb.satuan_terkecil, mb.harga_estimasi FROM daftar_belanja db LEFT JOIN master_bahan mb ON db.id_bahan = mb.id_bahan WHERE db.id_user = ? ORDER BY db.status_beli ASC, db.id_belanja DESC");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $total = 0;
    foreach ($data as &$item) {
        $estimasi = (float)$item['jumlah_kurang'] * (int)$item['harga_estimasi'];
        $item['estimasi_total'] = $estimasi;
        if ((int)$item['status_beli'] === 0) {
            $total += $estimasi;
        }
    }
    unset($item);

    echo json_encode(['success' => true, 'data' => $data, 'total_estimasi' => $total]);
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action = isset($input['action']) ? $input['action'] : '';

    if ($action === 'add') {
        $idBahan = isset($input['id_bahan']) ? (int)$input['id_bahan'] : 0;
        $jumlah  = isset($input['jumlah_kurang']) ? (float)$input['jumlah_kurang'] : 0;

        if ($idBahan <= 0 || $jumlah <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $checkStmt = mysqli_prepare($conn, "SELECT id_belanja, jumlah_kurang FROM daftar_belanja WHERE id_user = ? AND id_bahan = ? AND status_beli = 0");
        mysqli_stmt_bind_param($checkStmt, 'ii', $userId, $idBahan);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        $existing = mysqli_fetch_assoc($checkResult);
        mysqli_stmt_close($checkStmt);

        if ($existing) {
            $newJumlah = (float)$existing['jumlah_kurang'] + $jumlah;
            $updateStmt = mysqli_prepare($conn, "UPDATE daftar_belanja SET jumlah_kurang = ? WHERE id_belanja = ?");
            mysqli_stmt_bind_param($updateStmt, 'di', $newJumlah, $existing['id_belanja']);
            mysqli_stmt_execute($updateStmt);
            mysqli_stmt_close($updateStmt);
        } else {
            $statusBeli = 0;
            $insertStmt = mysqli_prepare($conn, "INSERT INTO daftar_belanja (id_user, id_bahan, jumlah_kurang, status_beli) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insertStmt, 'iidi', $userId, $idBahan, $jumlah, $statusBeli);
            mysqli_stmt_execute($insertStmt);
            mysqli_stmt_close($insertStmt);
        }

        echo json_encode(['success' => true, 'message' => 'Bahan ditambahkan ke daftar belanja.']);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'complete') {
        $idBelanja = isset($input['id_belanja']) ? (int)$input['id_belanja'] : 0;
        if ($idBelanja <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $stmt = mysqli_prepare($conn, "UPDATE daftar_belanja SET status_beli = 1 WHERE id_belanja = ? AND id_user = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $idBelanja, $userId);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Item ditandai selesai belanja.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal update: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'delete') {
        $idBelanja = isset($input['id_belanja']) ? (int)$input['id_belanja'] : 0;
        if ($idBelanja <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM daftar_belanja WHERE id_belanja = ? AND id_user = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $idBelanja, $userId);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Item dihapus dari daftar belanja.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal hapus: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
mysqli_close($conn);
?>
