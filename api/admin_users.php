<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = mysqli_query($conn, 'SELECT id_user, username, email, kategori_mhs, foto_profil, hobi, role FROM users');
    if ($result) {
        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'users' => $users]);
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

    if ($action === 'save_user') {
        $id = isset($inputData['id_user']) ? (int)$inputData['id_user'] : 0;
        $username = isset($inputData['username']) ? trim($inputData['username']) : '';
        $email = isset($inputData['email']) ? trim($inputData['email']) : '';
        $role = isset($inputData['role']) ? trim($inputData['role']) : 'user';
        $kategori = isset($inputData['kategori_mhs']) && $inputData['kategori_mhs'] !== '' ? trim($inputData['kategori_mhs']) : null;
        $hobi = isset($inputData['hobi']) && $inputData['hobi'] !== '' ? trim($inputData['hobi']) : null;
        $password = isset($inputData['password']) ? trim($inputData['password']) : '';

        if (empty($username) || empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Username dan email wajib diisi.']);
            mysqli_close($conn);
            exit();
        }

        if ($id === 0) {
            // Create new user
            if (empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Password wajib diisi untuk pengguna baru.']);
                mysqli_close($conn);
                exit();
            }
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, 'INSERT INTO users (username, password, email, role, kategori_mhs, hobi) VALUES (?, ?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssssss', $username, $hashedPass, $email, $role, $kategori, $hobi);
        } else {
            if (!empty($password)) {
                $hashedPass = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, role = ?, kategori_mhs = ?, hobi = ?, password = ? WHERE id_user = ?');
                mysqli_stmt_bind_param($stmt, 'ssssssi', $username, $email, $role, $kategori, $hobi, $hashedPass, $id);
            } else {
                $stmt = mysqli_prepare($conn, 'UPDATE users SET username = ?, email = ?, role = ?, kategori_mhs = ?, hobi = ? WHERE id_user = ?');
                mysqli_stmt_bind_param($stmt, 'sssssi', $username, $email, $role, $kategori, $hobi, $id);
            }
        }

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Pengguna berhasil disimpan.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }

    if ($action === 'delete_user') {
        $id = isset($inputData['id_user']) ? (int)$inputData['id_user'] : 0;

        if ($id === $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Anda tidak bisa menghapus akun Anda sendiri.']);
            mysqli_close($conn);
            exit();
        }

        $stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE id_user = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Pengguna berhasil dihapus.']);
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
