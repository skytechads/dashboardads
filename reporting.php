<?php
require_once "config.php";

// Penjaga Halaman: Harus login untuk akses
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$user_role = $_SESSION["role"];
$user_id = $_SESSION["id"];

// --- Inisialisasi Filter dan Sortir ---
$selected_client_id = $_GET['client_id'] ?? '';
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Logika untuk sortir
$sortable_columns = ['report_date', 'campaign_name', 'impressions', 'clicks', 'views', 'vtr_percentage', 'ad_format', 'complete'];
$sort_column = $_GET['sort'] ?? 'report_date';
$sort_order = $_GET['order'] ?? 'DESC';
if (!in_array($sort_column, $sortable_columns)) $sort_column = 'report_date';
if (!in_array(strtoupper($sort_order), ['ASC', 'DESC'])) $sort_order = 'DESC';

// --- Ambil business_type user / client ---
if ($user_role == 'admin' && !empty($selected_client_id)) {
    $q = $mysqli->prepare("SELECT business_type FROM users WHERE id = ?");
    $q->bind_param('i', $selected_client_id);
    $q->execute();
    $res = $q->get_result();
    $user_data = $res->fetch_assoc();
    $business_type = $user_data ? $user_data['business_type'] : '';
    $q->close();
} else {
    $q = $mysqli->prepare("SELECT business_type FROM users WHERE id = ?");
    $q->bind_param('i', $user_id);
    $q->execute();
    $res = $q->get_result();
    $user_data = $res->fetch_assoc();
    $business_type = $user_data ? $user_data['business_type'] : '';
    $q->close();
}

// --- Logika Query Utama ---
$base_sql = "SELECT * FROM report_data WHERE 1=1";
$params = [];
$types = '';
if ($user_role == 'admin') {
    if (!empty($selected_client_id)) {
        $base_sql .= " AND user_id = ?";
        $params[] = $selected_client_id;
        $types .= 'i';
    }
} else {
    $base_sql .= " AND user_id = ?";
    $params[] = $user_id;
    $types .= 'i';
}
$base_sql .= " AND report_date BETWEEN ? AND ?";
$params[] = $start_date;
$params[] = $end_date;
$types .= 'ss';
$base_sql .= " ORDER BY $sort_column $sort_order";

$report_results = [];
if ($stmt = $mysqli->prepare($base_sql)) {
    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $report_results[] = $row;
    }
    $stmt->close();
}

// --- Export CSV (otomatis menyesuaikan business type dan kolom) ---
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=report_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    if ($business_type == 'OTT') {
        fputcsv($output, ['Date', 'Ad Format', 'Impression', 'Click', 'CTR', 'Complete', 'Completion Rate']);
        foreach ($report_results as $row) {
            $impr = $row['impressions'] ?? '';
            $clk  = $row['clicks'] ?? '';
            $ctr  = ($impr > 0) ? round(($clk / $impr) * 100, 2) . '%' : '';
            $comp = $row['complete'] ?? '';
            $comp_rate = ($row['ad_format'] == 'Live Ad Insertion' && $impr > 0 && $comp !== '') ? round(($comp / $impr) * 100, 2) . '%' : '';
            $line = [$row['report_date'], $row['ad_format'], $impr, $clk, $ctr];
            if ($row['ad_format'] == 'Live Ad Insertion') {
                $line[] = $comp;
                $line[] = $comp_rate;
            } else {
                $line[] = '';
                $line[] = '';
            }
            fputcsv($output, $line);
        }
    } else { // YouTube dan default
        fputcsv($output, ['Date', 'Campaign', 'Impression', 'Clicks', 'Views', 'VTR %']);
        foreach ($report_results as $row) {
            fputcsv($output, [
                $row['report_date'],
                $row['campaign_name'],
                $row['impressions'],
                $row['clicks'],
                $row['views'],
                $row['vtr_percentage']
            ]);
        }
    }
    fclose($output);
    exit;
}

// Ambil daftar klien untuk dropdown (admin)
$clients_list = [];
if ($user_role == 'admin') {
    $sql_clients = "SELECT id, nama_lengkap FROM users WHERE role = 'client' ORDER BY nama_lengkap ASC";
    if ($result_clients = $mysqli->query($sql_clients)) {
        while ($row = $result_clients->fetch_assoc()) {
            $clients_list[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporting</title>
    <style>
        /* ... (style Anda boleh pakai yang sebelumnya, disingkat di sini) ... */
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
        .main-content h1{font-size:42px;margin-top:0;color:#2c3e50}
        .main-content p.date{font-size:18px;color:#555;margin-top:-20px;margin-bottom:30px;}
        .filter-container{background-color:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;}
        .filter-form{display:flex;flex-wrap:wrap;gap:20px;align-items:flex-end;}
        .filter-group{display:flex;flex-direction:column;}
        .filter-group label{font-weight:bold;margin-bottom:5px;}
        .filter-group select, .filter-group input{padding:8px;border:1px solid #ccc;border-radius:4px;font-size:14px;}
        .btn{padding:9px 20px;border:none;color:white;border-radius:4px;cursor:pointer;font-size:14px;text-decoration: none;}
        .btn-filter{background-color:#555;}
        .btn-export{background-color:#27ae60;}
        #live-filter-input{padding:8px;font-size:14px;border:1px solid #ccc;border-radius:4px;width:250px;}
        table{width:100%;border-collapse:collapse;margin-top:20px;font-size:14px;}
        table th, table td{border:1px solid #ccc;padding:10px;text-align:left;}
        table thead{background-color:#2c3e50;color:white;}
        table thead th a{color:white;text-decoration:none;}
        table thead th a:hover{text-decoration:underline;}
        .sort-arrow{float:right;color:#88aaff;}
        table tr:nth-child(even){background-color:#f2f2f2;}
        table td:nth-child(4), table td:nth-child(5), table td:nth-child(6), table td:nth-child(7){text-align:right;}
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><div class="menu-icon">&#9776;</div></div>
        <nav>
            <?php if ($user_role == 'admin'): ?>
                <a href="admin_dashboard.php">Home</a>
                <a href="reporting.php" class="active">Reporting</a>
                <a href="manage_report.php">Manage Report</a>
                <a href="manage_access.php">Manage Access</a>
            <?php else: ?>
                <a href="client_dashboard.php">Home</a>
                <a href="reporting.php" class="active">Reporting</a>
            <?php endif; ?>
            <a href="logout.php" class="sign-out">Sign Out</a>
        </nav>
        <img src="logo.png" alt="Logo" class="logo">
    </aside>

    <main class="main-content">
        <h1>Reporting</h1>
        <p class="date"><?php echo date("l, j F Y"); ?></p>
        <div class="filter-container">
            <form class="filter-form" method="GET" action="reporting.php">
                <?php if ($user_role == 'admin'): ?>
                <div class="filter-group">
                    <label for="client_id">Pick a Client</label>
                    <select name="client_id" id="client_id">
                        <option value="">-- All Clients --</option>
                        <?php foreach($clients_list as $client): ?>
                            <option value="<?php echo $client['id']; ?>" <?php echo ($selected_client_id == $client['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($client['nama_lengkap']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="filter-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="<?php echo $start_date; ?>">
                </div>
                <div class="filter-group">
                    <label for="end_date">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="<?php echo $end_date; ?>">
                </div>
                <div class="filter-group">
                    <button type="submit" class="btn btn-filter">Ok</button>
                </div>
                <div class="filter-group">
                    <button type="submit" name="export_csv" value="1" class="btn btn-export">Download Report</button>
                </div>
            </form>
            <div style="margin-top:20px;">
                <label for="live-filter-input" style="font-weight:bold;">Search in Results:</label><br>
                <input type="text" id="live-filter-input" onkeyup="filterTable()" placeholder="Type to search...">
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <?php
                    // Sort helper
                    function createSortLink($column, $display, $current_sort, $current_order) {
                        $order = ($current_sort == $column && $current_order == 'ASC') ? 'DESC' : 'ASC';
                        $arrow = ($current_sort == $column) ? ($current_order == 'ASC' ? '▲' : '▼') : '';
                        $query_params = $_GET;
                        $query_params['sort'] = $column;
                        $query_params['order'] = $order;
                        unset($query_params['export_csv']);
                        return '<th><a href="?'.http_build_query($query_params).'">'.$display.' <span class="sort-arrow">'.$arrow.'</span></a></th>';
                    }

                    if ($business_type == 'OTT') {
                        echo createSortLink('report_date', 'Date', $sort_column, $sort_order);
                        echo createSortLink('ad_format', 'Ad Format', $sort_column, $sort_order);
                        echo createSortLink('impressions', 'Impression', $sort_column, $sort_order);
                        echo createSortLink('clicks', 'Click', $sort_column, $sort_order);
                        echo createSortLink('impressions', 'CTR', $sort_column, $sort_order);
                        echo createSortLink('complete', 'Complete', $sort_column, $sort_order);
                        echo createSortLink('complete', 'Completion Rate', $sort_column, $sort_order);
                    } else {
                        echo createSortLink('report_date', 'Date', $sort_column, $sort_order);
                        echo createSortLink('campaign_name', 'Campaign', $sort_column, $sort_order);
                        echo createSortLink('impressions', 'Impression', $sort_column, $sort_order);
                        echo createSortLink('clicks', 'Clicks', $sort_column, $sort_order);
                        echo createSortLink('views', 'Views', $sort_column, $sort_order);
                        echo createSortLink('vtr_percentage', 'VTR %', $sort_column, $sort_order);
                    }
                    ?>
                </tr>
            </thead>
            <tbody id="report-table-body">
                <?php if (!empty($report_results)): ?>
                    <?php foreach($report_results as $data): ?>
                        <?php if ($business_type == 'OTT'): ?>
                            <tr>
                                <td><?php echo date('l, j F', strtotime($data['report_date'])); ?></td>
                                <td><?php echo htmlspecialchars($data['ad_format'] ?? '-'); ?></td>
                                <?php
                                    $impr = $data['impressions'] ?? 0;
                                    $clk = $data['clicks'] ?? 0;
                                    $comp = $data['complete'] ?? '';
                                    $ctr = ($impr > 0) ? round(($clk / $impr) * 100, 2) . '%' : '';
                                    $comp_rate = ($data['ad_format'] == 'Live Ad Insertion' && $impr > 0 && $comp !== '') ? round(($comp / $impr) * 100, 2) . '%' : '';
                                ?>
                                <td style="text-align:right;"><?php echo number_format($impr); ?></td>
                                <td style="text-align:right;"><?php echo number_format($clk); ?></td>
                                <td style="text-align:right;"><?php echo $ctr; ?></td>
                                <?php if ($data['ad_format'] == 'Live Ad Insertion'): ?>
                                    <td style="text-align:right;"><?php echo number_format($comp); ?></td>
                                    <td style="text-align:right;"><?php echo $comp_rate; ?></td>
                                <?php else: ?>
                                    <td></td>
                                    <td></td>
                                <?php endif; ?>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td><?php echo date('l, j F', strtotime($data['report_date'])); ?></td>
                                <td><?php echo htmlspecialchars($data['campaign_name']); ?></td>
                                <td style="text-align:right;"><?php echo number_format($data['impressions']); ?></td>
                                <td style="text-align:right;"><?php echo number_format($data['clicks']); ?></td>
                                <td style="text-align:right;"><?php echo number_format($data['views']); ?></td>
                                <td style="text-align:right;"><?php echo number_format($data['vtr_percentage'], 2); ?>%</td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo ($business_type == 'OTT' ? 7 : 6); ?>" style="text-align:center;">No report data found for the selected criteria.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    <script>
    function filterTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("live-filter-input");
        filter = input.value.toUpperCase();
        table = document.getElementById("report-table-body");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            let rowMatch = false;
            td = tr[i].getElementsByTagName("td");
            for (let j = 0; j < td.length; j++) {
                if (td[j]) {
                    txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        rowMatch = true;
                        break;
                    }
                }
            }
            if (rowMatch) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
    </script>
</body>
</html>