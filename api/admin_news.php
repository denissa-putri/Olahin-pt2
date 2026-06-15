<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = mysqli_query($conn, 'SELECT id_berita, judul, gambar_url, link_tujuan, views FROM berita_trending ORDER BY views DESC');
    if ($result) {
        $news = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'news' => $news]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    mysqli_close($conn);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = json_decode(file_get_contents('php://input'), true);
    $action = isset($inputData['action']) ? $inputData['action'] : '';

    if ($action === 'save_news') {
        $id = isset($inputData['id_berita']) ? (int)$inputData['id_berita'] : 0;
        $judul = isset($inputData['judul']) ? trim($inputData['judul']) : '';
        $gambar_url = isset($inputData['gambar_url']) ? trim($inputData['gambar_url']) : '';
        $link_tujuan = isset($inputData['link_tujuan']) ? trim($inputData['link_tujuan']) : '#';
        $views = isset($inputData['views']) ? (int)$inputData['views'] : 0;

        if (empty($judul)) {
            echo json_encode(['success' => false, 'message' => 'Judul berita wajib diisi.']);
            mysqli_close($conn);
            exit();
        }

        if ($id === 0) {
            $stmt = mysqli_prepare($conn, 'INSERT INTO berita_trending (judul, gambar_url, link_tujuan, views) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sssi', $judul, $gambar_url, $link_tujuan, $views);
        } else {
            $stmt = mysqli_prepare($conn, 'UPDATE berita_trending SET judul = ?, gambar_url = ?, link_tujuan = ?, views = ? WHERE id_berita = ?');
            mysqli_stmt_bind_param($stmt, 'sssii', $judul, $gambar_url, $link_tujuan, $views, $id);
        }

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Berita berhasil disimpan.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'delete_news') {
        $id = isset($inputData['id_berita']) ? (int)$inputData['id_berita'] : 0;
        $stmt = mysqli_prepare($conn, 'DELETE FROM berita_trending WHERE id_berita = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Berita berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action requested.']);
    mysqli_close($conn);
    exit();
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
mysqli_close($conn);
?>
