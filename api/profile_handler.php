<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireLogin();

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = mysqli_prepare($conn, 'SELECT id_user, username, email, kategori_mhs, foto_profil, deskripsi, hobi, role FROM users WHERE id_user = ?');
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan.']);
    }
    mysqli_close($conn);
    exit();

} elseif ($method === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $kategori = isset($_POST['kategori_mhs']) ? trim($_POST['kategori_mhs']) : null;
    $hobi = isset($_POST['hobi']) ? trim($_POST['hobi']) : null;
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : null;

    if (empty($username) || empty($email)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nama dan email tidak boleh kosong.']);
        mysqli_close($conn);
        exit();
    }

    $currentStmt = mysqli_prepare($conn, 'SELECT foto_profil FROM users WHERE id_user = ?');
    mysqli_stmt_bind_param($currentStmt, 'i', $userId);
    mysqli_stmt_execute($currentStmt);
    $currentResult = mysqli_stmt_get_result($currentStmt);
    $currentUser = mysqli_fetch_assoc($currentResult);
    $fotoFilename = $currentUser ? $currentUser['foto_profil'] : 'default.png';
    mysqli_stmt_close($currentStmt);

    $deleteFoto = isset($_POST['delete_foto']) ? $_POST['delete_foto'] : '0';
    if ($deleteFoto === '1') {
        if ($fotoFilename !== 'default.png') {
            $filePath = __DIR__ . '/../uploads/' . $fotoFilename;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $fotoFilename = 'default.png';
    }

    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK && $deleteFoto !== '1') {
        $fileTmpPath = $_FILES['foto_profil']['tmp_name'];
        $fileName = $_FILES['foto_profil']['name'];
        $fileSize = $_FILES['foto_profil']['size'];

        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Harap upload format JPG, PNG, atau GIF.']);
            mysqli_close($conn);
            exit();
        }

        if ($fileSize > 2 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 2MB.']);
            mysqli_close($conn);
            exit();
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = 'user_' . $userId . '_' . time() . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $fotoFilename = $newFileName;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal memproses file upload.']);
            mysqli_close($conn);
            exit();
        }
    }

    $updateStmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, kategori_mhs = ?, hobi = ?, deskripsi = ?, foto_profil = ? WHERE id_user = ?');
    mysqli_stmt_bind_param($updateStmt, 'ssssssi', $username, $email, $kategori, $hobi, $deskripsi, $fotoFilename, $userId);

    if (mysqli_stmt_execute($updateStmt)) {
        $_SESSION['username'] = $username;
        echo json_encode([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'username' => $username,
            'foto_profil' => $fotoFilename
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($updateStmt)]);
    }
    mysqli_stmt_close($updateStmt);
    mysqli_close($conn);
    exit();
}
?>
