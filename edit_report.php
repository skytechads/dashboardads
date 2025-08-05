<?php
require_once "config.php";

// Cek login & admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}

$action_message = '';

// Delete logic
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $mysqli->prepare("DELETE FROM report_data WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $action_message = '<div class="notice success">Data berhasil dihapus.</div>';
    } else {
        $action_message = '<div class="notice error">Gagal menghapus data.</div>';
    }
    $stmt->close();
}

// Update logic (untuk update satu baris, inline)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_single'])) {
    $id = (int)$_POST['report_id'];
    $report_date = $_POST['report_date'];
    $campaign_name = $_POST['campaign_name'];
    $ad_format = $_POST['ad_format'] ?? null;
    $impressions = (int)$_POST['impressions'];
    $clicks = (int)$_POST['clicks'];
    $views = isset($_POST['views']) ? (int)$_POST['views'] : null;
    $complete = isset($_POST['complete']) ? (int)$_POST['complete'] : null;

    // Build query & bind sesuai business type
    if (isset($_POST['business_type']) && $_POST['business_type'] == 'OTT') {
        $sql = "UPDATE report_data SET report_date=?, campaign_name=?, ad_format=?, impressions=?, clicks=?, complete=? WHERE id=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssiiii", $report_date, $campaign_name, $ad_format, $impressions, $clicks, $complete, $id);
    } else {
        $sql = "UPDATE report_data SET report_date=?, campaign_name=?, impressions=?, clicks=?, views=? WHERE id=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssiiii", $report_date, $campaign_name, $impressions, $clicks, $views, $id);
    }
    if ($stmt->execute()) {
        $action_message = '<div class="notice success">Data berhasil diupdate.</div>';
    } else {
        $action_message = '<div class="notice error">Gagal update data.</div>';
    }
    $stmt->close();
}

// Ambil client list (dengan business_type)
$clients_list = [];
$sql_clients = "SELECT id, nama_lengkap, business_type FROM users WHERE role = 'client' ORDER BY nama_lengkap ASC";
if ($result_clients = $mysqli->query($sql_clients)) {
    while ($row = $result_clients->fetch_assoc()) {
        $clients_list[] = $row;
    }
}

// Pilih client yang sedang dipilih
$selected_client_id = $_GET['client_id'] ?? ($clients_list[0]['id'] ?? null);
$selected_business_type = '';
foreach ($clients_list as $c) {
    if ($c['id'] == $selected_client_id) $selected_business_type = $c['business_type'];
}

// Ambil data report
$report_data = [];
if ($selected_client_id) {
    $sql_reports = "SELECT * FROM report_data WHERE user_id = ? ORDER BY report_date DESC";
    if ($stmt = $mysqli->prepare($sql_reports)) {
        $stmt->bind_param("i", $selected_client_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $report_data[] = $row;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #ffffff;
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
            flex-grow: 1;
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
            margin-top: 20px;
            background-color: #34495e;
            color: white;
        }
        .sidebar .sign-out:hover {
            background-color: #2c3e50;
        }
        .sidebar .logo {
            margin-top: auto;
            padding-top: 20px;
            align-self: center;
            max-width: 100px;
            opacity: 0.8;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
        }
        .main-content {
            flex-grow: 1;
            padding: 40px;
            margin-left: 250px;
        }
        .main-content h1 {
            font-size: 42px;
            margin-top: 0;
            color: #2c3e50;
        }
        .back-link {
            color: #3498db;
            text-decoration: none;
            margin-bottom: 24px;
            display: inline-block;
            font-weight: bold;
            font-size: 1.09em;
        }
        .input-group label {
            font-weight: bold;
            color: #232c3c;
            font-size: 1.13em;
            margin-bottom: 8px;
            display: block;
            margin-top: 10px;
        }
        #client_id_select, .pick-client-big {
            width: 50%;
            font-size: 0.9em;
            border-radius: 10px;
            padding: 9px 12px;
            margin: 10px 0 22px 0;
            border: 1.5px solid #b4b4b4;
            outline: none;
            background: #fff;
            box-sizing: border-box;
            appearance: none;
            -webkit-appearance: none;
            font-family: inherit;
            color: #213144;
            box-shadow: 0 1px 8px rgba(0,30,150,0.05);
            transition: border 0.2s;
        }
        #client_id_select:focus, .pick-client-big:focus {
            border: 1.5px solid #7d60b2;
        }
        .table-wrapper {
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: auto;
            background: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table th, table td {
            border: 1px solid #e1e8f0;
            padding: 12px 8px;
            text-align: left;
            font-size: 1em;
            background: none;
        }
        table thead th {
            background-color: #f4f4f4;
            color: #232c3c;
            font-weight: 700;
            font-size: 1.08em;
        }
        table input, table select {
            width: 97%;
            font-size: 1em;
            border-radius: 7px;
            border: 1px solid #e0e3ef;
            background: #fafbff;
            padding: 7px 10px;
            box-sizing: border-box;
        }
        table input:disabled { background: #eee; }
        .notice {
            padding: 16px 20px;
            border-radius: 7px;
            margin-bottom: 24px;
            color: white;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 2px 8px rgba(0,50,110,0.08);
        }
        .notice.success { background-color: #2ecc71; }
        .notice.error { background-color: #e74c3c; }
        .action-btns {
            display: flex;
            gap: 12px;
        }
        .action-btns .btn-edit {
            background: #b7c1c9;
            color: #233144;
            border-radius: 20px;
            border: none;
            font-size: 1.04em;
            font-weight: 700;
            padding: 9px 26px;
            transition: background .15s;
        }
        .action-btns .btn-edit:hover {
            background: #a4b1bd;
        }
        .action-btns .btn-delete {
            background: #e74c3c;
            color: #fff;
            border-radius: 20px;
            border: none;
            font-size: 1.04em;
            font-weight: 700;
            padding: 9px 26px;
            transition: background .15s;
        }
        .action-btns .btn-delete:hover {
            background: #d43c2b;
        }
        @media (max-width: 900px) {
            .main-content { padding: 18px 6px 18px 6px; margin-left: 120px; }
            .sidebar { width: 110px; min-width: 100px; }
        }
        @media (max-width: 650px) {
            .main-content { padding: 7px 2vw; margin-left: 0; }
            .sidebar { width: 100vw; min-width: 0; position:relative; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="menu-icon">&#9776;</div>
        </div>
        <nav>
            <a href="admin_dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='admin_dashboard.php') ? 'active' : ''; ?>">Home</a>
            <a href="reporting.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='reporting.php') ? 'active' : ''; ?>">Reporting</a>
            <a href="manage_report.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='manage_report.php' || basename($_SERVER['PHP_SELF'])=='edit_report.php') ? 'active' : ''; ?>">Manage Report</a>
            <a href="manage_access.php" class="<?php echo (basename($_SERVER['PHP_SELF'])=='manage_access.php') ? 'active' : ''; ?>">Manage Access</a>
            <a href="logout.php" class="sign-out">Sign Out</a>
        </nav>
        <img src="logo.png" alt="Logo" class="logo">
    </aside>
    <main class="main-content">
        <a href="manage_report.php" class="back-link">&larr; Back to Manage Report</a>
        <h1>Edit Data</h1>
        <?php echo $action_message; ?>
        <form action="edit_report.php" method="GET" id="client-select-form" style="margin-bottom:8px;">
            <div class="input-group">
                <label for="client_id_select">Pick a Client</label>
                <select name="client_id" id="client_id_select" class="pick-client-big" onchange="document.getElementById('client-select-form').submit()">
                     <?php if (empty($clients_list)): ?>
                        <option>No clients found</option>
                    <?php else: ?>
                        <option value="">-- Select Client --</option>
                        <?php foreach($clients_list as $client): ?>
                            <option value="<?php echo $client['id']; ?>" <?php echo ($selected_client_id == $client['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($client['nama_lengkap']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
        </form>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <?php if ($selected_business_type == 'OTT'): ?>
                            <th>Date</th>
                            <th>Campaign</th>
                            <th>Ad Format</th>
                            <th>Impression</th>
                            <th>Click</th>
                            <th>Complete</th>
                            <th>Action</th>
                        <?php else: ?>
                            <th>Date</th>
                            <th>Campaign</th>
                            <th>Impression</th>
                            <th>Clicks</th>
                            <th>Views</th>
                            <th>Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($report_data)): ?>
                    <?php foreach($report_data as $row): ?>
                        <tr>
                            <form method="POST" action="edit_report.php?client_id=<?php echo $selected_client_id; ?>">
                                <input type="hidden" name="report_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="business_type" value="<?php echo $selected_business_type; ?>">
                                <?php if ($selected_business_type == 'OTT'): ?>
                                    <td><input type="date" name="report_date" value="<?php echo $row['report_date']; ?>"></td>
                                    <td><input type="text" name="campaign_name" value="<?php echo htmlspecialchars($row['campaign_name']); ?>"></td>
                                    <td>
                                        <select name="ad_format" style="width:130px;">
                                            <option value="Pop-Up Full Banner" <?php if($row['ad_format']=='Pop-Up Full Banner') echo 'selected'; ?>>Pop-Up Full Banner</option>
                                            <option value="Live Ad Insertion" <?php if($row['ad_format']=='Live Ad Insertion') echo 'selected'; ?>>Live Ad Insertion</option>
                                            <option value="Display Ads" <?php if($row['ad_format']=='Display Ads') echo 'selected'; ?>>Display Ads</option>
                                            <option value="Premium Banner" <?php if($row['ad_format']=='Premium Banner') echo 'selected'; ?>>Premium Banner</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="impressions" value="<?php echo $row['impressions']; ?>"></td>
                                    <td><input type="number" name="clicks" value="<?php echo $row['clicks']; ?>"></td>
                                    <td>
                                        <?php if($row['ad_format']=='Live Ad Insertion'): ?>
                                            <input type="number" name="complete" value="<?php echo $row['complete']; ?>">
                                        <?php else: ?>
                                            <input type="number" name="complete" value="" disabled style="background:#eee;">
                                        <?php endif; ?>
                                    </td>
                                <?php else: ?>
                                    <td><input type="date" name="report_date" value="<?php echo $row['report_date']; ?>"></td>
                                    <td><input type="text" name="campaign_name" value="<?php echo htmlspecialchars($row['campaign_name']); ?>"></td>
                                    <td><input type="number" name="impressions" value="<?php echo $row['impressions']; ?>"></td>
                                    <td><input type="number" name="clicks" value="<?php echo $row['clicks']; ?>"></td>
                                    <td><input type="number" name="views" value="<?php echo $row['views']; ?>"></td>
                                <?php endif; ?>
                                <td class="action-btns">
                                    <button type="submit" name="edit_single" class="btn-edit">Edit</button>
                                    <a href="edit_report.php?client_id=<?php echo $selected_client_id; ?>&delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this row?')">Delete</a>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo ($selected_business_type=='OTT'?7:6); ?>" style="text-align:center;">No data found for this client.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>