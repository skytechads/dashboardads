<?php
require_once "config.php";

// PENJAGA HALAMAN ADMIN
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}

$action_message = '';

// --- PROSES INPUT YOUTUBE ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_youtube_report'])) {
    $user_id = $_POST['user_id'];
    $report_date = $_POST['report_date'];
    $campaign_name = $_POST['campaign_name'];
    $impressions = (int)$_POST['impressions'];
    $clicks = (int)$_POST['clicks'];
    $views = (int)$_POST['views'];

    // Simpan ad_format = 'YouTube'
    $ad_format = 'YouTube';

    // Masukkan data ke DB
    $sql = "INSERT INTO report_data (user_id, report_date, campaign_name, ad_format, impressions, clicks, views)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("isssiii", $user_id, $report_date, $campaign_name, $ad_format, $impressions, $clicks, $views);
        if ($stmt->execute()) {
            $action_message = '<div class="notice success">Laporan YouTube berhasil ditambahkan!</div>';
        } else {
            $action_message = '<div class="notice error">Error: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    }
}

// --- PROSES INPUT OTT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_ott_report'])) {
    $user_id = $_POST['user_id'];
    $report_date = $_POST['report_date'];
    $campaign_name = $_POST['campaign_name'];
    $ad_format = $_POST['ad_format'];
    $impressions = (int)($_POST['impressions'] ?? 0);
    $clicks = (int)($_POST['clicks'] ?? 0);
    // Kolom di database: 'complete', bukan 'completes'
    $complete = (isset($_POST['complete']) && $_POST['ad_format'] == 'Live Ad Insertion') ? (int)$_POST['complete'] : null;

    // Masukkan data ke DB
    $sql = "INSERT INTO report_data (user_id, report_date, campaign_name, ad_format, impressions, clicks, complete)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("isssiii", $user_id, $report_date, $campaign_name, $ad_format, $impressions, $clicks, $complete);
        if ($stmt->execute()) {
            $action_message = '<div class="notice success">Laporan OTT berhasil ditambahkan!</div>';
        } else {
            $action_message = '<div class="notice error">Error: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    }
}

// Ambil daftar semua client (termasuk business_type)
$clients_list = [];
$sql_clients = "SELECT id, nama_lengkap, business_type FROM users WHERE role = 'client' ORDER BY nama_lengkap ASC";
if ($result_clients = $mysqli->query($sql_clients)) {
    while ($row = $result_clients->fetch_assoc()) {
        $clients_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Report - Admin</title>
    <style>
        /* ...CSS sama seperti sebelumnya... */
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;margin:0;background-color:#fff;display:flex}
        .sidebar{width:250px;background:linear-gradient(to bottom, #d2e4f5, #b8d3eb);height:100vh;padding:20px;box-sizing:border-box;display:flex;flex-direction:column;position:fixed;border-right:1px solid #ccc}
        .main-content{flex-grow:1;padding:40px;margin-left:250px;}
        .main-content h1{font-size:36px;color:#2c3e50;margin:0;}
        a.back-link{color:#3498db;text-decoration:none;margin-bottom:20px;display:inline-block;font-weight:bold;}
        .form-section { border-top: 2px solid #eee; padding-top: 20px; margin-top:20px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        .input-group input, .input-group select { width: 100%; max-width: 500px; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 16px;}
        .submit-btn { padding: 12px 30px; border: none; border-radius: 25px; font-weight: bold; cursor: pointer; background: linear-gradient(90deg,#8e44ad,#3498db); color: white; font-size: 16px; float: right; }
        .hidden { display: none; }
        .notice{padding:15px;border-radius:5px;margin-bottom:20px;color:white;font-weight:bold;}
        .notice.success{background-color:#2ecc71;}
        .notice.error{background-color:#e74c3c;}
        .sidebar-header{padding:0 10px 20px 10px;margin-bottom:20px}
        .menu-icon{background-color:#2c3e50;color:white;border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;font-size:20px;cursor:pointer}
        .sidebar nav{display:flex;flex-direction:column;flex-grow:1}
        .sidebar nav a{display:block;color:#2c3e50;text-decoration:none;padding:15px 20px;margin-bottom:10px;border-radius:25px;font-weight:bold;transition:background-color .3s}
        .sidebar nav a:hover{background-color:rgba(255,255,255,.5)}
        .sidebar nav a.active{color:white;background:linear-gradient(90deg,#8e44ad,#3498db)}
        .sidebar .sign-out{margin-top:20px;background-color:#34495e;color:white}
        .sidebar .sign-out:hover{background-color:#2c3e50}
        .sidebar .logo{margin-top:auto;padding-top:20px;align-self:center;max-width:100px;opacity:.8;border-top:1px solid rgba(255,255,255,.3)}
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
        <a href="manage_report.php" class="back-link">&larr; Back to Manage Report</a>
        <h1>Input Report Data</h1>
        <p>Pilih klien untuk menampilkan formulir input yang sesuai.</p>
        <?php echo $action_message; ?>

        <div class="input-group">
            <label for="client_selector">Pick a Client</label>
            <select id="client_selector" name="user_id">
                <option value="">-- Select Client --</option>
                <?php foreach($clients_list as $client): ?>
                    <option value="<?php echo $client['id']; ?>" data-type="<?php echo $client['business_type']; ?>">
                        <?php echo htmlspecialchars($client['nama_lengkap']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- YouTube Form -->
        <form action="input_report.php" method="POST" id="form-youtube" class="form-section hidden">
            <input type="hidden" name="user_id" class="form-user-id">
            <h2>Input Report: YouTube</h2>
            <div class="input-group">
                <label for="yt_report_date">Date</label>
                <input type="date" name="report_date" id="yt_report_date" required>
            </div>
            <div class="input-group">
                <label for="yt_campaign_name">Campaign</label>
                <input type="text" name="campaign_name" id="yt_campaign_name" required>
            </div>
            <div class="input-group">
                <label for="yt_impressions">Impression</label>
                <input type="number" name="impressions" id="yt_impressions" required>
            </div>
            <div class="input-group">
                <label for="yt_clicks">Clicks</label>
                <input type="number" name="clicks" id="yt_clicks" required>
            </div>
            <div class="input-group">
                <label for="yt_views">Views</label>
                <input type="number" name="views" id="yt_views" required>
            </div>
            <button type="submit" name="add_youtube_report" class="submit-btn">Input Report</button>
        </form>

        <!-- OTT Form -->
        <form action="input_report.php" method="POST" id="form-ott" class="form-section hidden">
            <input type="hidden" name="user_id" class="form-user-id">
            <h2>Input Report: OTT</h2>
            <div class="input-group">
                <label for="ott_report_date">Date</label>
                <input type="date" name="report_date" id="ott_report_date" required>
            </div>
            <div class="input-group">
                <label for="ott_campaign_name">Campaign</label>
                <input type="text" name="campaign_name" id="ott_campaign_name" required>
            </div>
            <div class="input-group">
                <label for="ad_format">Ad Format</label>
                <select name="ad_format" id="ad_format" required>
                    <option value="">-- Pilih Format --</option>
                    <option value="Pop-Up Full Banner">Pop-Up Full Banner</option>
                    <option value="Live Ad Insertion">Live Ad Insertion</option>
                    <option value="Display Ads">Display Ads</option>
                    <option value="Premium Banner">Premium Banner</option>
                </select>
            </div>
            <div id="ott_metrics">
                <div class="input-group metric-group" data-format="Pop-Up Full Banner,Live Ad Insertion,Display Ads,Premium Banner">
                    <label for="ott_impressions">Impression</label>
                    <input type="number" name="impressions" id="ott_impressions">
                </div>
                <div class="input-group metric-group" data-format="Pop-Up Full Banner,Live Ad Insertion,Display Ads,Premium Banner">
                    <label for="ott_clicks">Click</label>
                    <input type="number" name="clicks" id="ott_clicks">
                </div>
                <!-- Perbaikan: input harus bernama 'complete' agar cocok dengan backend -->
                <div class="input-group metric-group" data-format="Live Ad Insertion">
                    <label for="ott_complete">Complete</label>
                    <input type="number" name="complete" id="ott_complete">
                </div>
            </div>
            <p style="font-size:12px; color:#777;">*CTR & Completion Rate akan dihitung otomatis.</p>
            <button type="submit" name="add_ott_report" class="submit-btn">Input Report</button>
        </form>
    </main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const clientSelector = document.getElementById('client_selector');
    const formYoutube = document.getElementById('form-youtube');
    const formOtt = document.getElementById('form-ott');
    const adFormatSelector = document.getElementById('ad_format');
    const ottMetricGroups = document.querySelectorAll('#ott_metrics .metric-group');

    // Fungsi untuk menampilkan form yang sesuai
    clientSelector.addEventListener('change', function() {
        formYoutube.classList.add('hidden');
        formOtt.classList.add('hidden');

        const selectedOption = this.options[this.selectedIndex];
        const businessType = selectedOption.getAttribute('data-type');
        const selectedClientId = this.value;

        if (businessType === 'YouTube') {
            formYoutube.classList.remove('hidden');
            formYoutube.querySelector('.form-user-id').value = selectedClientId;
        } else if (businessType === 'OTT') {
            formOtt.classList.remove('hidden');
            formOtt.querySelector('.form-user-id').value = selectedClientId;
        }
    });

    // Fungsi untuk menampilkan metrik OTT yang sesuai
    adFormatSelector.addEventListener('change', function() {
        const selectedFormat = this.value;
        ottMetricGroups.forEach(group => {
            const requiredFormats = group.getAttribute('data-format').split(',');
            const input = group.querySelector('input');
            if (requiredFormats.includes(selectedFormat)) {
                group.classList.remove('hidden');
                input.required = true;
            } else {
                group.classList.add('hidden');
                input.required = false;
                input.value = '';
            }
        });
    });

    // Panggil event change sekali di awal untuk menyembunyikan semua field metrik OTT
    adFormatSelector.dispatchEvent(new Event('change'));
});
</script>
</body>
</html>