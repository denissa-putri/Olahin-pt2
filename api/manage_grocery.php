<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$currentMonthYear = date('Y-m');

$inputData = json_decode(file_get_contents('php://input'), true);
$action = isset($inputData['action']) ? $inputData['action'] : '';
$currentWeek = isset($inputData['minggu_ke']) ? (int)$inputData['minggu_ke'] : 1;
$currentWeek = max(1, min(4, $currentWeek));

function syncBudget($conn, $userId, $bulan_tahun) {
    $sumStmt = mysqli_prepare($conn, 'SELECT SUM(harga) as total FROM weekly_grocery WHERE id_user = ? AND bulan_tahun = ?');
    mysqli_stmt_bind_param($sumStmt, 'is', $userId, $bulan_tahun);
    mysqli_stmt_execute($sumStmt);
    $sumResult = mysqli_stmt_get_result($sumStmt);
    $row = mysqli_fetch_assoc($sumResult);
    $total = (int)($row['total'] ?? 0);
    mysqli_stmt_close($sumStmt);

    $updateStmt = mysqli_prepare($conn, 'UPDATE anggaran_user SET total_pengeluaran_aktual = ? WHERE id_user = ? AND bulan_tahun = ?');
    mysqli_stmt_bind_param($updateStmt, 'iis', $total, $userId, $bulan_tahun);
    mysqli_stmt_execute($updateStmt);
    mysqli_stmt_close($updateStmt);
}

if ($action === 'create') {
    $name = isset($inputData['nama_barang']) ? trim($inputData['nama_barang']) : '';
    $price = isset($inputData['harga']) ? (int)$inputData['harga'] : 0;
    $quantity = isset($inputData['kuantitas']) ? trim($inputData['kuantitas']) : '';
    $day = isset($inputData['hari']) ? trim($inputData['hari']) : '';
    $category = isset($inputData['kategori']) ? trim($inputData['kategori']) : 'Lainnya';

    $validDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    if (empty($name) || empty($quantity) || $price <= 0 || empty($category)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi dengan benar.']);
        mysqli_close($conn);
        exit();
    }
    
    if (!in_array($day, $validDays)) {
        $day = 'Senin';
    }

    $stmt = mysqli_prepare($conn, 'INSERT INTO weekly_grocery (id_user, nama_barang, kuantitas, harga, kategori, hari, minggu_ke, bulan_tahun) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'issisiss', $userId, $name, $quantity, $price, $category, $day, $currentWeek, $currentMonthYear);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        syncBudget($conn, $userId, $currentMonthYear);
        echo json_encode(['success' => true, 'message' => 'Bahan belanjaan berhasil ditambahkan.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($stmt)]);
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
    exit();

} elseif ($action === 'update') {
    $idGrocery = isset($inputData['id_grocery']) ? (int)$inputData['id_grocery'] : 0;
    $name = isset($inputData['nama_barang']) ? trim($inputData['nama_barang']) : '';
    $price = isset($inputData['harga']) ? (int)$inputData['harga'] : 0;
    $quantity = isset($inputData['kuantitas']) ? trim($inputData['kuantitas']) : '';
    $category = isset($inputData['kategori']) ? trim($inputData['kategori']) : 'Lainnya';

    if ($idGrocery <= 0 || empty($name) || empty($quantity) || $price <= 0 || empty($category)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data input tidak valid.']);
        mysqli_close($conn);
        exit();
    }

    $checkStmt = mysqli_prepare($conn, 'SELECT id_grocery FROM weekly_grocery WHERE id_grocery = ? AND id_user = ?');
    mysqli_stmt_bind_param($checkStmt, 'ii', $idGrocery, $userId);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    if (!mysqli_fetch_assoc($checkResult)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
        mysqli_stmt_close($checkStmt);
        mysqli_close($conn);
        exit();
    }
    mysqli_stmt_close($checkStmt);

    $updateStmt = mysqli_prepare($conn, 'UPDATE weekly_grocery SET nama_barang = ?, kuantitas = ?, harga = ?, kategori = ? WHERE id_grocery = ?');
    mysqli_stmt_bind_param($updateStmt, 'ssisi', $name, $quantity, $price, $category, $idGrocery);

    if (mysqli_stmt_execute($updateStmt)) {
        mysqli_stmt_close($updateStmt);
        syncBudget($conn, $userId, $currentMonthYear);
        echo json_encode(['success' => true, 'message' => 'Bahan belanjaan berhasil diubah.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($updateStmt)]);
        mysqli_stmt_close($updateStmt);
    }
    mysqli_close($conn);
    exit();

} elseif ($action === 'delete') {
    $idGrocery = isset($inputData['id_grocery']) ? (int)$inputData['id_grocery'] : 0;

    if ($idGrocery <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID tidak valid.']);
        mysqli_close($conn);
        exit();
    }

    $checkStmt = mysqli_prepare($conn, 'SELECT id_grocery FROM weekly_grocery WHERE id_grocery = ? AND id_user = ?');
    mysqli_stmt_bind_param($checkStmt, 'ii', $idGrocery, $userId);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    if (!mysqli_fetch_assoc($checkResult)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
        mysqli_stmt_close($checkStmt);
        mysqli_close($conn);
        exit();
    }
    mysqli_stmt_close($checkStmt);

    $deleteStmt = mysqli_prepare($conn, 'DELETE FROM weekly_grocery WHERE id_grocery = ?');
    mysqli_stmt_bind_param($deleteStmt, 'i', $idGrocery);

    if (mysqli_stmt_execute($deleteStmt)) {
        mysqli_stmt_close($deleteStmt);
        syncBudget($conn, $userId, $currentMonthYear);
        echo json_encode(['success' => true, 'message' => 'Bahan belanjaan berhasil dihapus.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($deleteStmt)]);
        mysqli_stmt_close($deleteStmt);
    }
    mysqli_close($conn);
    exit();

} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
    mysqli_close($conn);
    exit();
}
?>
