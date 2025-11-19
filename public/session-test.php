<?php

// File untuk menguji session
require_once __DIR__.'/../vendor/autoload.php';

// Mulai session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>Session Test</h1>";

// Tampilkan semua session data
echo "<h2>Session Data:</h2>";
if (!empty($_SESSION)) {
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>Tidak ada data session</p>";
}

// Tampilkan cookies
echo "<h2>Cookies:</h2>";
if (!empty($_COOKIE)) {
    echo "<pre>";
    print_r($_COOKIE);
    echo "</pre>";
} else {
    echo "<p>Tidak ada cookies</p>";
}

echo "<a href='/login'>Kembali ke Login</a>";