<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method === 'GET') {
    $query = "
        SELECT r.id_resep, r.judul_resep, r.porsi, r.waktu_memasak, r.instruksi_masak, r.id_user, u.username 
        FROM master_resep r 
        LEFT JOIN users u ON r.id_user = u.id_user 
        ORDER BY r.id_resep DESC
    ";
    
    $result = mysqli_query($conn, $query);
    $data = [];
    
    if ($result) {
        $recipes = mysqli_fetch_all($result, MYSQLI_ASSOC);
        foreach ($recipes as $r) {
            $id = (int)$r['id_resep'];
            $bahanQuery = "SELECT id_bahan, jumlah_kebutuhan, satuan FROM kebutuhan_bahan_resep WHERE id_resep = $id";
            $bahanResult = mysqli_query($conn, $bahanQuery);
            $r['bahan'] = $bahanResult ? mysqli_fetch_all($bahanResult, MYSQLI_ASSOC) : [];
            $data[] = $r;
        }
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    
    mysqli_close($conn);
    exit();
}

if ($method === 'POST') {
    $action = isset($input['action']) ? $input['action'] : '';
    
    if ($action === 'create') {
        $judul = isset($input['judul_resep']) ? mysqli_real_escape_string($conn, $input['judul_resep']) : '';
        $porsi = isset($input['porsi']) ? (int)$input['porsi'] : 0;
        $waktu = isset($input['waktu_memasak']) ? (int)$input['waktu_memasak'] : 0;
        $instruksi = isset($input['instruksi_masak']) ? mysqli_real_escape_string($conn, $input['instruksi_masak']) : '';
        $bahanList = isset($input['bahan_list']) && is_array($input['bahan_list']) ? $input['bahan_list'] : [];
        
        if (empty($judul) || $porsi <= 0 || $waktu <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }
        
        $insertQuery = "INSERT INTO master_resep (judul_resep, porsi, waktu_memasak, instruksi_masak) VALUES ('$judul', $porsi, $waktu, '$instruksi')";
        
        if (mysqli_query($conn, $insertQuery)) {
            $idResep = mysqli_insert_id($conn);
            foreach ($bahanList as $b) {
                $idBahan = (int)$b['id_bahan'];
                $qty = (float)$b['jumlah'];
                $satuan = mysqli_real_escape_string($conn, $b['satuan']);
                if ($idBahan > 0) {
                    mysqli_query($conn, "INSERT INTO kebutuhan_bahan_resep (id_resep, id_bahan, jumlah_kebutuhan, satuan) VALUES ($idResep, $idBahan, $qty, '$satuan')");
                }
            }
            echo json_encode(['status' => 'success', 'message' => 'Resep berhasil ditambahkan.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambah resep: ' . mysqli_error($conn)]);
        }
        
        mysqli_close($conn);
        exit();
    }
    
    if ($action === 'update') {
        $idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
        $judul = isset($input['judul_resep']) ? mysqli_real_escape_string($conn, $input['judul_resep']) : '';
        $porsi = isset($input['porsi']) ? (int)$input['porsi'] : 0;
        $waktu = isset($input['waktu_memasak']) ? (int)$input['waktu_memasak'] : 0;
        $instruksi = isset($input['instruksi_masak']) ? mysqli_real_escape_string($conn, $input['instruksi_masak']) : '';
        $bahanList = isset($input['bahan_list']) && is_array($input['bahan_list']) ? $input['bahan_list'] : [];
        
        if ($idResep <= 0 || empty($judul) || $porsi <= 0 || $waktu <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Data tidak valid.']);
            mysqli_close($conn);
            exit();
        }
        
        $updateQuery = "UPDATE master_resep SET judul_resep = '$judul', porsi = $porsi, waktu_memasak = $waktu, instruksi_masak = '$instruksi' WHERE id_resep = $idResep";
        
        if (mysqli_query($conn, $updateQuery)) {
            mysqli_query($conn, "DELETE FROM kebutuhan_bahan_resep WHERE id_resep = $idResep");
            foreach ($bahanList as $b) {
                $idBahan = (int)$b['id_bahan'];
                $qty = (float)$b['jumlah'];
                $satuan = mysqli_real_escape_string($conn, $b['satuan']);
                if ($idBahan > 0) {
                    mysqli_query($conn, "INSERT INTO kebutuhan_bahan_resep (id_resep, id_bahan, jumlah_kebutuhan, satuan) VALUES ($idResep, $idBahan, $qty, '$satuan')");
                }
            }
            echo json_encode(['status' => 'success', 'message' => 'Resep berhasil diupdate.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate resep: ' . mysqli_error($conn)]);
        }
        
        mysqli_close($conn);
        exit();
    }
    
    if ($action === 'delete') {
        $idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
        
        if ($idResep <= 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'ID Resep tidak valid.']);
            mysqli_close($conn);
            exit();
        }
        
        mysqli_query($conn, "DELETE FROM kebutuhan_bahan_resep WHERE id_resep = $idResep");
        
        $deleteQuery = "DELETE FROM master_resep WHERE id_resep = $idResep";
        
        if (mysqli_query($conn, $deleteQuery)) {
            echo json_encode(['status' => 'success', 'message' => 'Resep berhasil dihapus.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus resep: ' . mysqli_error($conn)]);
        }
        
        mysqli_close($conn);
        exit();
    }
    
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid.']);
    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan.']);
mysqli_close($conn);
?>
