<?php

// File untuk membersihkan session dan redirect ke login
require_once __DIR__.'/../vendor/autoload.php';

// Mulai session
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Hapus cookies
if (isset($_SERVER['HTTP_COOKIE'])) {
    $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
    foreach($cookies as $cookie) {
        $parts = explode('=', $cookie);
        $name = trim($parts[0]);
        setcookie($name, '', time()-1000);
        setcookie($name, '', time()-1000, '/');
    }
}

// Redirect ke login
header('Location: /login');
exit();