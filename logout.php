<?php
// ======================================================================
// File: logout.php
// Proses untuk keluar dari sistem (sign out).
// ======================================================================

// Selalu mulai session untuk mengakses variabel session
session_start();
 
// Hapus semua variabel session
$_SESSION = array();
 
// Hancurkan session.
session_destroy();
 
// Arahkan kembali ke halaman login
header("location: login.php");
exit;

?>