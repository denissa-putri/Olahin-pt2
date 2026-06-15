<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];
$currentMonthYear = date('Y-m');

$stmt = mysqli_prepare($conn, 'SELECT target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun, kategori_terbanyak FROM anggaran_user WHERE id_user = ? AND bulan_tahun = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'is', $userId, $currentMonthYear);
mysqli_stmt_execute($stmt);
$budgetResult = mysqli_stmt_get_result($stmt);
$budget = mysqli_fetch_assoc($budgetResult);
mysqli_stmt_close($stmt);

if (!$budget) {
    $defaultTarget = 1500000;
    $defaultSpent = 120000;
    $defaultWeek = 1;
    $defaultKategori = 'Bumbu Dapur';
    $insertStmt = mysqli_prepare($conn, 'INSERT INTO anggaran_user (id_user, target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun, kategori_terbanyak) VALUES (?, ?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($insertStmt, 'iiiiss', $userId, $defaultTarget, $defaultSpent, $defaultWeek, $currentMonthYear, $defaultKategori);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);

    $stmt2 = mysqli_prepare($conn, 'SELECT target_bulanan, total_pengeluaran_aktual, minggu_ke, bulan_tahun, kategori_terbanyak FROM anggaran_user WHERE id_user = ? AND bulan_tahun = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt2, 'is', $userId, $currentMonthYear);
    mysqli_stmt_execute($stmt2);
    $budgetResult2 = mysqli_stmt_get_result($stmt2);
    $budget = mysqli_fetch_assoc($budgetResult2);
    mysqli_stmt_close($stmt2);
}

$newsResult = mysqli_query($conn, 'SELECT id_berita, judul, gambar_url, link_tujuan, views FROM berita_trending ORDER BY views DESC LIMIT 3');
$newsList = [];
if ($newsResult) {
    $newsList = mysqli_fetch_all($newsResult, MYSQLI_ASSOC);
}

if (empty($newsList)) {
    $mockNews = [
        ['judul' => 'Fluktuatif, Harga Cabai Rawit, dari 65 Ribu ke 76 Ribu, Kini Turun 70 rb - Gema Surya FM', 'gambar_url' => 'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?q=80&w=600&auto=format&fit=crop', 'link_tujuan' => '#', 'views' => 120],
        ['judul' => 'Permintaan melonjak menjadi penyebab bawang merah naik harga!', 'gambar_url' => 'https://images.unsplash.com/photo-1618512496248-a07fe8376624?q=80&w=600&auto=format&fit=crop', 'link_tujuan' => '#', 'views' => 95],
        ['judul' => 'Harga beras naik terus, pakar ekonomi beri komentar ini', 'gambar_url' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=600&auto=format&fit=crop', 'link_tujuan' => '#', 'views' => 240]
    ];

    $insertNews = mysqli_prepare($conn, 'INSERT INTO berita_trending (judul, gambar_url, link_tujuan, views) VALUES (?, ?, ?, ?)');
    foreach ($mockNews as $item) {
        mysqli_stmt_bind_param($insertNews, 'sssi', $item['judul'], $item['gambar_url'], $item['link_tujuan'], $item['views']);
        mysqli_stmt_execute($insertNews);
    }
    mysqli_stmt_close($insertNews);

    $newsResult2 = mysqli_query($conn, 'SELECT id_berita, judul, gambar_url, link_tujuan, views FROM berita_trending ORDER BY views DESC LIMIT 3');
    if ($newsResult2) {
        $newsList = mysqli_fetch_all($newsResult2, MYSQLI_ASSOC);
    }
}

$catStmt = mysqli_prepare($conn, 'SELECT kategori, COUNT(*) as jumlah, SUM(harga) as total_harga FROM weekly_grocery WHERE id_user = ? AND bulan_tahun = ? AND minggu_ke = ? GROUP BY kategori ORDER BY jumlah DESC LIMIT 3');
$defaultMinggu = 1;
mysqli_stmt_bind_param($catStmt, 'isi', $userId, $currentMonthYear, $defaultMinggu);
mysqli_stmt_execute($catStmt);
$catResult = mysqli_stmt_get_result($catStmt);
$categories = [];
if ($catResult) {
    $categories = mysqli_fetch_all($catResult, MYSQLI_ASSOC);
}
mysqli_stmt_close($catStmt);

$recipes = [
    ['judul' => 'Mie Goreng', 'deskripsi' => 'Mie lembut dengan sayuran yang melimpah', 'waktu' => '15 Min', 'kesulitan' => 'Mudah', 'porsi' => '2 Porsi', 'rating' => '4.8', 'gambar' => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?q=80&w=600&auto=format&fit=crop'],
    ['judul' => 'Ayam geprek', 'deskripsi' => 'Ayam goreng renyah digepuk cabai', 'waktu' => '15 Min', 'kesulitan' => 'Mudah', 'porsi' => '2 Porsi', 'rating' => '4.9', 'gambar' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=600&auto=format&fit=crop'],
    ['judul' => 'Pancake', 'deskripsi' => 'Pancake tepung lembut dipadu selai manis', 'waktu' => '15 Min', 'kesulitan' => 'Mudah', 'porsi' => '2 Porsi', 'rating' => '4.7', 'gambar' => 'https://images.unsplash.com/photo-1528207776546-365bb710ee93?q=80&w=600&auto=format&fit=crop']
];

echo json_encode([
    'success' => true,
    'username' => $username,
    'budget' => $budget,
    'news' => $newsList,
    'categories' => $categories,
    'recipes' => $recipes
]);

mysqli_close($conn);
?>
