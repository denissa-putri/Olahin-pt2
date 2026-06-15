<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Unauthorized. Please log in.'
        ]);
        exit();
    }
}


function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Forbidden. Admin access required.'
        ]);
        exit();
    }
}


function requireUser() {
    requireLogin();
    if ($_SESSION['role'] !== 'user') {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Forbidden. Standard user access required.'
        ]);
        exit();
    }
}
?>
