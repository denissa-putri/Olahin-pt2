<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Hanya menerima POST.']);
    exit();
}

$userId      = $_SESSION['user_id'];
$idResep     = isset($_POST['id_resep'])     ? (int)$_POST['id_resep']                                           : 0;
$teksCatatan = isset($_POST['teks_catatan']) ? mysqli_real_escape_string($conn, trim($_POST['teks_catatan']))     : '';
$fileAudio   = 'NULL';

if (isset($_FILES['audio']) && $_FILES['audio']['error'] === UPLOAD_ERR_OK) {
    $namaFile  = time() . '_' . basename($_FILES['audio']['name']);
    $targetDir = __DIR__ . '/../uploads/audio/';

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (move_uploaded_file($_FILES['audio']['tmp_name'], $targetDir . $namaFile)) {
        $audioPath = 'uploads/audio/' . $namaFile;
        $fileAudio = "'" . mysqli_real_escape_string($conn, $audioPath) . "'";
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah file audio.']);
        mysqli_close($conn);
        exit();
    }
}

$result = mysqli_query($conn, "INSERT INTO catatan_masak (id_user, id_resep, teks_catatan, file_audio) VALUES ($userId, $idResep, '$teksCatatan', $fileAudio)");

if ($result) {
    echo json_encode(['status' => 'success', 'message' => 'Catatan berhasil disimpan.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
