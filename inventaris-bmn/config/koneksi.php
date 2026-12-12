<?php
// Koneksi ke database MySQL (sesuaikan kalau password MySQL kamu beda)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_inventaris";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

session_start();

// Fungsi bantu supaya teks aman ditampilkan (anti XSS)
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
