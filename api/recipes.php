<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $stmt = mysqli_prepare($conn, "SELECT id_resep AS id, judul_resep AS title, instruksi_masak AS instructions, kesulitan, porsi, waktu_memasak, gambar_url, id_user FROM master_resep WHERE id_user = ? OR id_user IS NULL ORDER BY id_resep DESC");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    foreach ($data as &$recipe) {
        $bahanStmt = mysqli_prepare($conn, "
            SELECT rb.id_resep_bahan, rb.id_bahan, rb.nama_bahan_custom, rb.jumlah, mb.nama_bahan, mb.satuan_terkecil, mb.harga_estimasi 
            FROM resep_bahan rb 
            LEFT JOIN master_bahan mb ON rb.id_bahan = mb.id_bahan 
            WHERE rb.id_resep = ?
            UNION ALL
            SELECT kbr.id_kebutuhan AS id_resep_bahan, kbr.id_bahan, NULL AS nama_bahan_custom, CAST(kbr.jumlah_kebutuhan AS CHAR) AS jumlah, mb.nama_bahan, kbr.satuan AS satuan_terkecil, mb.harga_estimasi 
            FROM kebutuhan_bahan_resep kbr
            LEFT JOIN master_bahan mb ON kbr.id_bahan = mb.id_bahan
            WHERE kbr.id_resep = ?
        ");
        mysqli_stmt_bind_param($bahanStmt, 'ii', $recipe['id'], $recipe['id']);
        mysqli_stmt_execute($bahanStmt);
        $bahanResult = mysqli_stmt_get_result($bahanStmt);
        $recipe['bahan'] = mysqli_fetch_all($bahanResult, MYSQLI_ASSOC);
        mysqli_stmt_close($bahanStmt);
    }
    unset($recipe);

    echo json_encode(['status' => 'success', 'data' => $data]);
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action       = isset($input['action'])             ? $input['action']                                                     : 'create';
    $title        = isset($input['title'])              ? mysqli_real_escape_string($conn, trim($input['title']))              : '';
    $instructions = isset($input['instructions'])       ? mysqli_real_escape_string($conn, trim($input['instructions']))       : '';
    $bahanList    = isset($input['bahan'])               ? $input['bahan']                                                      : [];

    if (empty($title) || empty($instructions)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Judul dan instruksi wajib diisi.']);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'create') {
        $result = mysqli_query($conn, "INSERT INTO master_resep (id_user, judul_resep, instruksi_masak) VALUES ($userId, '$title', '$instructions')");

        if ($result) {
            $newResepId = mysqli_insert_id($conn);

            if (!empty($bahanList) && is_array($bahanList)) {
                foreach ($bahanList as $bahan) {
                    $namaBahan = isset($bahan['nama_bahan']) ? trim($bahan['nama_bahan']) : '';
                    $jumlah = isset($bahan['jumlah']) ? trim($bahan['jumlah']) : '';
                    
                    if (isset($bahan['id_bahan']) && $bahan['id_bahan'] > 0) {
                        $idBahan = (int)$bahan['id_bahan'];
                        $bahanStmt = mysqli_prepare($conn, "INSERT INTO resep_bahan (id_resep, id_bahan, nama_bahan_custom, jumlah) VALUES (?, ?, ?, ?)");
                        mysqli_stmt_bind_param($bahanStmt, 'iiss', $newResepId, $idBahan, $namaBahan, $jumlah);
                    } else {
                        $bahanStmt = mysqli_prepare($conn, "INSERT INTO resep_bahan (id_resep, id_bahan, nama_bahan_custom, jumlah) VALUES (?, NULL, ?, ?)");
                        mysqli_stmt_bind_param($bahanStmt, 'iss', $newResepId, $namaBahan, $jumlah);
                    }
                    
                    if ($bahanStmt) {
                        mysqli_stmt_execute($bahanStmt);
                        mysqli_stmt_close($bahanStmt);
                    }
                }
            }

            echo json_encode(['status' => 'success', 'message' => 'Resep berhasil ditambahkan.', 'id_resep' => $newResepId]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }
    } elseif ($action === 'update') {
        $idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
        
        $check = mysqli_query($conn, "SELECT id_resep FROM master_resep WHERE id_resep = $idResep AND id_user = $userId");
        if (mysqli_num_rows($check) === 0) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak atau resep tidak ditemukan.']);
            mysqli_close($conn);
            exit();
        }

        $result = mysqli_query($conn, "UPDATE master_resep SET judul_resep = '$title', instruksi_masak = '$instructions' WHERE id_resep = $idResep");
        
        if ($result) {
            mysqli_query($conn, "DELETE FROM resep_bahan WHERE id_resep = $idResep");
            
            if (!empty($bahanList) && is_array($bahanList)) {
                foreach ($bahanList as $bahan) {
                    $namaBahan = isset($bahan['nama_bahan']) ? trim($bahan['nama_bahan']) : '';
                    $jumlah = isset($bahan['jumlah']) ? trim($bahan['jumlah']) : '';
                    
                    if (isset($bahan['id_bahan']) && $bahan['id_bahan'] > 0) {
                        $idBahan = (int)$bahan['id_bahan'];
                        $bahanStmt = mysqli_prepare($conn, "INSERT INTO resep_bahan (id_resep, id_bahan, nama_bahan_custom, jumlah) VALUES (?, ?, ?, ?)");
                        mysqli_stmt_bind_param($bahanStmt, 'iiss', $idResep, $idBahan, $namaBahan, $jumlah);
                    } else {
                        $bahanStmt = mysqli_prepare($conn, "INSERT INTO resep_bahan (id_resep, id_bahan, nama_bahan_custom, jumlah) VALUES (?, NULL, ?, ?)");
                        mysqli_stmt_bind_param($bahanStmt, 'iss', $idResep, $namaBahan, $jumlah);
                    }
                    
                    if ($bahanStmt) {
                        mysqli_stmt_execute($bahanStmt);
                        mysqli_stmt_close($bahanStmt);
                    }
                }
            }
            echo json_encode(['status' => 'success', 'message' => 'Resep berhasil diperbarui.', 'id_resep' => $idResep]);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal: ' . mysqli_error($conn)]);
        }
    }
    
    mysqli_close($conn);
    exit();
}

if ($method === 'DELETE') {
    $id = isset($input['id']) ? (int)$input['id'] : 0;

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid.']);
        mysqli_close($conn);
        exit();
    }

    $check = mysqli_query($conn, "SELECT id_resep FROM master_resep WHERE id_resep = $id AND id_user = $userId");
    if (mysqli_num_rows($check) === 0) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
        mysqli_close($conn);
        exit();
    }

    mysqli_query($conn, "DELETE FROM master_resep WHERE id_resep = $id");
    echo json_encode(['status' => 'success', 'message' => 'Resep berhasil dihapus.']);
    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan.']);
mysqli_close($conn);
?>
