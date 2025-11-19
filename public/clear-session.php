<?php
// File untuk membersihkan session dan redirect ke login
// Akses: http://127.0.0.1:8000/clear-session

// Mulai session
session_start();

// Hapus semua data session
$_SESSION = array();

// Jika ingin menghancurkan session sepenuhnya
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: /login');
exit();