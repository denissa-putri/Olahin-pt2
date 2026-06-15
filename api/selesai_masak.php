<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Hanya menerima POST.']);
    exit();
}

$userId = $_SESSION['user_id'];
$input  = json_decode(file_get_contents('php://input'), true);
$idResep = isset($input['id_resep']) ? (int)$input['id_resep'] : 0;
$bahanUsed = isset($input['bahan_used']) ? $input['bahan_used'] : [];

if ($idResep <= 0 || empty($bahanUsed)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Data resep atau bahan tidak valid.']);
    mysqli_close($conn);
    exit();
}

$bahanKurang = [];

foreach ($bahanUsed as $bahan) {
    $idBahan = isset($bahan['id_bahan']) ? (int)$bahan['id_bahan'] : 0;
    $jumlahUsed = isset($bahan['jumlah']) ? (float)$bahan['jumlah'] : 0;

    if ($idBahan <= 0 || $jumlahUsed <= 0) continue;

    // Check user's stock for this ingredient
    $stokStmt = mysqli_prepare($conn, "SELECT id_stok, kuantitas FROM stok_user WHERE id_user = ? AND id_bahan = ? LIMIT 1");
    mysqli_stmt_bind_param($stokStmt, 'ii', $userId, $idBahan);
    mysqli_stmt_execute($stokStmt);
    $stokResult = mysqli_stmt_get_result($stokStmt);
    $stok = mysqli_fetch_assoc($stokResult);
    mysqli_stmt_close($stokStmt);

    if ($stok) {
        $currentQty = (float)$stok['kuantitas'];
        $newQty = $currentQty - $jumlahUsed;

        if ($newQty <= 0) {
            // Delete stock entry (habis)
            $delStmt = mysqli_prepare($conn, "DELETE FROM stok_user WHERE id_stok = ?");
            mysqli_stmt_bind_param($delStmt, 'i', $stok['id_stok']);
            mysqli_stmt_execute($delStmt);
            mysqli_stmt_close($delStmt);

            // Add shortage to shopping list
            $shortage = abs($newQty) > 0 ? abs($newQty) : $jumlahUsed;
            $bahanKurang[] = ['id_bahan' => $idBahan, 'jumlah' => $shortage];
        } else {
            // Update reduced stock
            $newQtyStr = (string)$newQty;
            $updateStmt = mysqli_prepare($conn, "UPDATE stok_user SET kuantitas = ? WHERE id_stok = ?");
            mysqli_stmt_bind_param($updateStmt, 'si', $newQtyStr, $stok['id_stok']);
            mysqli_stmt_execute($updateStmt);
            mysqli_stmt_close($updateStmt);
        }
    } else {
        $bahanKurang[] = ['id_bahan' => $idBahan, 'jumlah' => $jumlahUsed];
    }
}

foreach ($bahanKurang as $item) {
    // We need to fetch the nama_bahan first to check existing and insert
    $nameStmt = mysqli_prepare($conn, "SELECT nama_bahan FROM master_bahan WHERE id_bahan = ?");
    mysqli_stmt_bind_param($nameStmt, 'i', $item['id_bahan']);
    mysqli_stmt_execute($nameStmt);
    $nameResult = mysqli_stmt_get_result($nameStmt);
    $nameRow = mysqli_fetch_assoc($nameResult);
    mysqli_stmt_close($nameStmt);
    $namaBarang = $nameRow ? $nameRow['nama_bahan'] : 'Bahan Tidak Diketahui';

    $checkStmt = mysqli_prepare($conn, "SELECT id_grocery, kuantitas FROM weekly_grocery WHERE id_user = ? AND nama_barang = ?");
    mysqli_stmt_bind_param($checkStmt, 'is', $userId, $namaBarang);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    $existing = mysqli_fetch_assoc($checkResult);
    mysqli_stmt_close($checkStmt);

    if ($existing) {
        $newJumlah = (float)$existing['kuantitas'] + $item['jumlah'];
        $newJumlahStr = (string)$newJumlah;
        $updateStmt = mysqli_prepare($conn, "UPDATE weekly_grocery SET kuantitas = ? WHERE id_grocery = ?");
        mysqli_stmt_bind_param($updateStmt, 'si', $newJumlahStr, $existing['id_grocery']);
        mysqli_stmt_execute($updateStmt);
        mysqli_stmt_close($updateStmt);
    } else {
        $kuantitasStr = (string)$item['jumlah'];
        $harga = 0; 
        $hari = date('l'); 
        $minggu_ke = 1; 
        $bulan_tahun = date('Y-m');

        $insertStmt = mysqli_prepare($conn, "INSERT INTO weekly_grocery (id_user, nama_barang, kuantitas, harga, kategori, hari, minggu_ke, bulan_tahun) VALUES (?, ?, ?, ?, 'Lainnya', ?, ?, ?)");
        mysqli_stmt_bind_param($insertStmt, 'issisis', $userId, $namaBarang, $kuantitasStr, $harga, $hari, $minggu_ke, $bulan_tahun);
        if ($insertStmt) {
            mysqli_stmt_execute($insertStmt);
            mysqli_stmt_close($insertStmt);
        }
    }
}

echo json_encode([
    'success' => true,
    'message' => 'Selesai masak! Stok telah dikurangi.',
    'bahan_kurang' => count($bahanKurang),
    'detail_kurang' => $bahanKurang
]);

mysqli_close($conn);
?>
