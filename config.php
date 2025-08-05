<?php
// File: config.php

// GANTI DENGAN INFORMASI ANDA DARI TAHAP 1
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'ctloejsq_admin_portal'); // Ganti dengan Username Database Anda
define('DB_PASSWORD', 'p[eVTljTR*s_@Ru?'); // Ganti dengan Password Database Anda
define('DB_NAME', 'ctloejsq_portal_db'); // Ganti dengan Nama Database Anda

// Membuat koneksi ke database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($mysqli === false){
    die("ERROR: Tidak bisa terhubung ke database. " . $mysqli->connect_error);
}

// Memulai Session (Penting untuk sistem login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>