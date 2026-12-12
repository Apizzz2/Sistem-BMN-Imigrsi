<?php
// Cek apakah user sudah login. Dipanggil di setiap halaman.
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

function isAdmin() {
    return $_SESSION['role'] === 'admin';
}

// Halaman yang hanya boleh diakses admin
function hanyaAdmin() {
    if (!isAdmin()) {
        die("Akses ditolak. Halaman ini khusus admin.");
    }
}
