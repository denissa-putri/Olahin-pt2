<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$idResep = isset($_GET['id_resep']) ? (int)$_GET['id_resep'] : 0;

if ($idResep <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID resep tidak valid.']);
    mysqli_close($conn);
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT cm.id_catatan, cm.teks_catatan, cm.file_audio, u.username FROM catatan_masak cm LEFT JOIN users u ON cm.id_user = u.id_user WHERE cm.id_resep = ? AND cm.id_user = ? ORDER BY cm.id_catatan DESC");
mysqli_stmt_bind_param($stmt, 'ii', $idResep, $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$catatan = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'data' => $catatan]);
mysqli_close($conn);
?>
