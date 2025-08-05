<?php
// Memanggil file config.php yang sudah ada sesi
require_once "config.php";

// PENJAGA HALAMAN ADMIN
// Cek jika user sudah login, jika tidak, lempar ke halaman login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
// Cek jika user adalah admin, jika bukan, lempar
if ($_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #ffffff; /* Latar belakang konten menjadi putih */
            display: flex;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #d2e4f5, #b8d3eb);
            height: 100vh;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            position: fixed;
            border-right: 1px solid #ccc;
        }
        .sidebar-header {
            padding: 0 10px 20px 10px;
            margin-bottom: 20px;
        }
        .menu-icon {
            background-color: #2c3e50;
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
        }
        .sidebar nav {
            display: flex;
            flex-direction: column;
            flex-grow: 1; /* Membuat nav mengisi ruang yang tersedia */
        }
        .sidebar nav a {
            display: block;
            color: #2c3e50;
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 25px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .sidebar nav a:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }
        .sidebar nav a.active {
            color: white;
            background: linear-gradient(90deg, #8e44ad, #3498db);
        }
        .sidebar .sign-out {
            margin-top: 20px; /* Memberi jarak dari menu di atasnya */
            background-color: #34495e; /* Warna berbeda untuk sign out */
            color: white;
        }
        .sidebar .sign-out:hover {
            background-color: #2c3e50;
        }
        .sidebar .logo {
            margin-top: auto; /* Mendorong logo ke bagian paling bawah */
            padding-top: 20px;
            align-self: center;
            max-width: 100px;
            opacity: 0.8;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
        }
        .main-content {
            flex-grow: 1;
            padding: 40px;
            margin-left: 250px; /* Sama dengan lebar sidebar */
        }
        .main-content h1 {
            font-size: 42px; /* Sedikit lebih besar */
            margin-top: 0;
            color: #2c3e50;
        }
        .main-content p {
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="menu-icon">&#9776;</div>
        </div>
        <nav>
            <a href="admin_dashboard.php" class="active">Home</a>
            <a href="reporting.php">Reporting</a>
            <a href="manage_report.php">Manage Report</a>
            <a href="manage_access.php">Manage Access</a>
            
            <a href="logout.php" class="sign-out">Sign Out</a>
        </nav>
        
        <img src="logo.png" alt="Logo" class="logo">
    </aside>

    <main class="main-content">
        <h1>Welcome <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?>!</h1>
        <p><?php echo date("l, j F Y"); ?></p>

        <p>This is your main dashboard. You can add summaries, quick stats, or shortcuts here in the future.</p>
        
    </main>
</body>
</html>