<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

$uResult = mysqli_query($conn, 'SELECT COUNT(*) as cnt FROM users');
$nResult = mysqli_query($conn, 'SELECT COUNT(*) as cnt FROM berita_trending');
$bResult = mysqli_query($conn, 'SELECT COUNT(*) as cnt FROM anggaran_user');

if ($uResult && $nResult && $bResult) {
    $uCount = mysqli_fetch_assoc($uResult)['cnt'];
    $nCount = mysqli_fetch_assoc($nResult)['cnt'];
    $bCount = mysqli_fetch_assoc($bResult)['cnt'];

    echo json_encode([
        'success' => true,
        'stats' => [
            'users' => $uCount,
            'news' => $nCount,
            'budgets' => $bCount
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>
