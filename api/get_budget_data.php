<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$currentMonthYear = date('Y-m');
$currentWeek = isset($_GET['week']) ? (int)$_GET['week'] : 1;
$currentWeek = max(1, min(4, $currentWeek));

$stmt = mysqli_prepare($conn, 'SELECT target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun FROM anggaran_user WHERE id_user = ? AND bulan_tahun = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'is', $userId, $currentMonthYear);
mysqli_stmt_execute($stmt);
$budgetResult = mysqli_stmt_get_result($stmt);
$budget = mysqli_fetch_assoc($budgetResult);
mysqli_stmt_close($stmt);

if (!$budget) {
    $defaultTarget = 1500000;
    $defaultSpent = 0;
    $defaultWeek = 1;
    $insertStmt = mysqli_prepare($conn, 'INSERT INTO anggaran_user (id_user, target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($insertStmt, 'iiiis', $userId, $defaultTarget, $defaultSpent, $defaultWeek, $currentMonthYear);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);

    $stmt2 = mysqli_prepare($conn, 'SELECT target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun FROM anggaran_user WHERE id_user = ? AND bulan_tahun = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt2, 'is', $userId, $currentMonthYear);
    mysqli_stmt_execute($stmt2);
    $budgetResult2 = mysqli_stmt_get_result($stmt2);
    $budget = mysqli_fetch_assoc($budgetResult2);
    mysqli_stmt_close($stmt2);
}

$groceryStmt = mysqli_prepare($conn, 'SELECT id_grocery, nama_barang, kuantitas, harga, kategori, hari, minggu_ke FROM weekly_grocery WHERE id_user = ? AND bulan_tahun = ? AND minggu_ke = ?');
mysqli_stmt_bind_param($groceryStmt, 'isi', $userId, $currentMonthYear, $currentWeek);
mysqli_stmt_execute($groceryStmt);
$groceryResult = mysqli_stmt_get_result($groceryStmt);
$groceries = [];
if ($groceryResult) {
    $groceries = mysqli_fetch_all($groceryResult, MYSQLI_ASSOC);
}
mysqli_stmt_close($groceryStmt);

$days = ['Senin' => [], 'Selasa' => [], 'Rabu' => [], 'Kamis' => [], 'Jumat' => []];
foreach ($groceries as $item) {
    $day = $item['hari'];
    if (array_key_exists($day, $days)) {
        $days[$day][] = $item;
    }
}

$chartStmt = mysqli_prepare($conn, 'SELECT minggu_ke, SUM(harga) as total FROM weekly_grocery WHERE id_user = ? AND bulan_tahun = ? GROUP BY minggu_ke');
mysqli_stmt_bind_param($chartStmt, 'is', $userId, $currentMonthYear);
mysqli_stmt_execute($chartStmt);
$chartResult = mysqli_stmt_get_result($chartStmt);
$chartData = [];
if ($chartResult) {
    $chartData = mysqli_fetch_all($chartResult, MYSQLI_ASSOC);
}
mysqli_stmt_close($chartStmt);

$weeklySummary = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
foreach ($chartData as $row) {
    $w = (int)$row['minggu_ke'];
    if (isset($weeklySummary[$w])) {
        $weeklySummary[$w] = (int)$row['total'];
    }
}

echo json_encode([
    'success' => true,
    'budget' => $budget,
    'groceries' => $days,
    'weekly_chart' => $weeklySummary
]);

mysqli_close($conn);
?>
