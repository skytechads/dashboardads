<?php
// File: proses_login.php

// Sertakan file konfigurasi. Ini akan menghubungkan ke DB dan memulai sesi.
require_once "config.php";

// Definisikan variabel untuk menampung pesan error
$login_err = "";

// Cek apakah form telah disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Cek apakah username kosong
    if (empty(trim($_POST["username"]))) {
        $login_err = "Silakan masukkan username.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Cek apakah password kosong
    if (empty(trim($_POST["password"]))) {
        $login_err = "Silakan masukkan password Anda.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Jika tidak ada error validasi
    if (empty($login_err)) {
        // Siapkan query SELECT
        $sql = "SELECT id, username, password, nama_lengkap, role, business_type FROM users WHERE username = ?";

        if ($stmt = $mysqli->prepare($sql)) {
            // Bind variabel ke statement sebagai parameter
            $stmt->bind_param("s", $param_username);
            $param_username = $username;

            // Coba eksekusi statement
            if ($stmt->execute()) {
                // Simpan hasil query
                $stmt->store_result();

                // Cek jika username ada, jika ya, verifikasi password
                if ($stmt->num_rows == 1) {
                    // Bind hasil variabel
                    $stmt->bind_result($id, $username, $hashed_password, $nama_lengkap, $role, $business_type);
                    if ($stmt->fetch()) {
                        // Verifikasi password yang diinput dengan hash di database
                        if (password_verify($password, $hashed_password)) {
                            // Password benar!
                            // Pastikan sesi sudah dimulai (sebenarnya sudah di config.php)
                            if (session_status() === PHP_SESSION_NONE) {
                                session_start();
                            }

                            // Simpan data ke dalam variabel sesi
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["nama_lengkap"] = $nama_lengkap;
                            $_SESSION["role"] = $role;
                            $_SESSION["business_type"] = $business_type; // <-- BARIS BARU

                            // **LOGIKA PENTING: Arahkan berdasarkan peran (role)**
                            if ($role == 'admin') {
                                header("location: admin_dashboard.php");
                            } elseif ($role == 'client') {
                                header("location: client_dashboard.php");
                            }
                            exit; // Penting untuk menghentikan eksekusi skrip setelah redirect

                        } else {
                            // Password tidak valid
                            $login_err = "Username atau password yang Anda masukkan tidak valid.";
                        }
                    }
                } else {
                    // Username tidak ditemukan
                    $login_err = "Username atau password yang Anda masukkan tidak valid.";
                }
            } else {
                echo "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
            }

            // Tutup statement
            $stmt->close();
        }
    }

    // Jika terjadi error login, kembalikan ke halaman login dengan pesan error
    if (!empty($login_err)) {
        // Pastikan sesi sudah dimulai untuk membawa pesan error
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['login_error'] = $login_err;
        header("location: login.php");
        exit;
    }

    // Tutup koneksi
    $mysqli->close();
}
?>