<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $result = mysqli_query($conn, "SELECT cm.id_catatan, cm.id_user, cm.id_resep, cm.teks_catatan, cm.file_audio, u.username, mr.judul_resep FROM catatan_masak cm LEFT JOIN users u ON cm.id_user = u.id_user LEFT JOIN master_resep mr ON cm.id_resep = mr.id_resep ORDER BY cm.id_catatan DESC");
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action = isset($input['action']) ? $input['action'] : '';

    if ($action === 'create') {
        $idUser = isset($input['id_user']) ? (int)$input['id_user'] : 0;
        $idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
        $teks = isset($input['teks_catatan']) ? mysqli_real_escape_string($conn, $input['teks_catatan']) : '';
        $audio = isset($input['file_audio']) ? mysqli_real_escape_string($conn, $input['file_audio']) : '';

        if ($idUser <= 0 || $idResep <= 0 || empty($teks)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $query = "INSERT INTO catatan_masak (id_user, id_resep, teks_catatan, file_audio) VALUES ($idUser, $idResep, '$teks', '$audio')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Catatan berhasil ditambahkan.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }
        mysqli_close($conn);
        exit();
    }

    if ($action === 'update') {
        $idCatatan = isset($input['id_catatan']) ? (int)$input['id_catatan'] : 0;
        $idUser = isset($input['id_user']) ? (int)$input['id_user'] : 0;
        $idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
        $teks = isset($input['teks_catatan']) ? mysqli_real_escape_string($conn, $input['teks_catatan']) : '';
        $audio = isset($input['file_audio']) ? mysqli_real_escape_string($conn, $input['file_audio']) : '';

        if ($idCatatan <= 0 || $idUser <= 0 || $idResep <= 0 || empty($teks)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $query = "UPDATE catatan_masak SET id_user = $idUser, id_resep = $idResep, teks_catatan = '$teks', file_audio = '$audio' WHERE id_catatan = $idCatatan";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Catatan berhasil diupdate.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }
        mysqli_close($conn);
        exit();
    }

    if ($action === 'delete') {
        $id = isset($input['id_catatan']) ? (int)$input['id_catatan'] : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
            mysqli_close($conn);
            exit();
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM catatan_masak WHERE id_catatan = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Catatan berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal: ' . mysqli_stmt_error($stmt)]);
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
