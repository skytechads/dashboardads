<?php
// Memanggil file config.php yang sudah ada sesi
require_once "config.php";

// PENJAGA HALAMAN ADMIN
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Report - Admin</title>
    <style>
        /* Gaya Konsisten dari halaman admin lain */
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;margin:0;background-color:#fff;display:flex}
        .sidebar{width:250px;background:linear-gradient(to bottom, #d2e4f5, #b8d3eb);height:100vh;padding:20px;box-sizing:border-box;display:flex;flex-direction:column;position:fixed;border-right:1px solid #ccc}
        .sidebar-header{padding:0 10px 20px 10px;margin-bottom:20px}
        .menu-icon{background-color:#2c3e50;color:white;border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;font-size:20px;cursor:pointer}
        .sidebar nav{display:flex;flex-direction:column;flex-grow:1}
        .sidebar nav a{display:block;color:#2c3e50;text-decoration:none;padding:15px 20px;margin-bottom:10px;border-radius:25px;font-weight:bold;transition:background-color .3s}
        .sidebar nav a:hover{background-color:rgba(255,255,255,.5)}
        .sidebar nav a.active{color:white;background:linear-gradient(90deg,#8e44ad,#3498db)}
        .sidebar .sign-out{margin-top:20px;background-color:#34495e;color:white}
        .sidebar .sign-out:hover{background-color:#2c3e50}
        .sidebar .logo{margin-top:auto;padding-top:20px;align-self:center;max-width:100px;opacity:.8;border-top:1px solid rgba(255,255,255,.3)}
        .main-content{flex-grow:1;padding:40px;margin-left:250px}
        
        /* Gaya Spesifik untuk Halaman Menu Ini */
        .main-content h1{font-size:36px;color:#2c3e50;margin:0;}
        .main-content p.date{font-size:16px;color:#777;margin-bottom:80px;}
        .menu-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
        }
        .menu-button {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 200px;
            height: 80px;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            border-radius: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .menu-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><div class="menu-icon">&#9776;</div></div>
        <nav>
            <a href="admin_dashboard.php">Home</a>
            <a href="reporting.php">Reporting</a>
            <a href="manage_report.php" class="active">Manage Report</a>
            <a href="manage_access.php">Manage Access</a>
            <a href="logout.php" class="sign-out">Sign Out</a>
        </nav>
        <img src="logo.png" alt="Logo" class="logo">
    </aside>

    <main class="main-content">
        <h1>Manage Report</h1>
        <p class="date"><?php echo date("l, j F Y"); ?></p>

        <div class="menu-container">
            <a href="input_report.php" class="menu-button">Input Data</a>
            <a href="edit_report.php" class="menu-button">Edit Data</a>
            <a href="bulk_input.php" class="menu-button">Bulk Input</a>
        </div>
    </main>
</body>
</html>