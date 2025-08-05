<?php
require_once "config.php";

// --- LOGIKA UNTUK DOWNLOAD TEMPLATE ---
if (isset($_GET['download_template'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="bulk_input_template.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date', 'Campaign Name', 'Impression', 'Clicks', 'Views'], ';');
    fputcsv($output, ['23/06/2025', 'Contoh Campaign Produk A', '150000', '1200', '135000'], ';');
    fputcsv($output, ['24/06/2025', 'Contoh Campaign Produk B', '75000', '850', '68000'], ';');
    fclose($output);
    exit;
}

// PENJAGA HALAMAN ADMIN
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}

$action_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["report_file"])) {
    if (!isset($_POST['user_id']) || empty($_POST['user_id'])) {
        $action_message = '<div class="notice error">Error: Please select a client.</div>';
    } elseif ($_FILES["report_file"]["error"] > 0) {
        $action_message = '<div class="notice error">Error during file upload: ' . $_FILES["report_file"]["error"] . '</div>';
    } else {
        $user_id = $_POST['user_id'];
        $file_tmp_path = $_FILES['report_file']['tmp_name'];
        $file_name = $_FILES['report_file']['name'];
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_extension === 'csv') {
            $inserted_count = 0;
            $updated_count = 0;
            $failed_count = 0;
            $is_header = true;

            $check_stmt = $mysqli->prepare("SELECT id FROM report_data WHERE user_id = ? AND report_date = ? AND campaign_name = ?");
            $update_stmt = $mysqli->prepare("UPDATE report_data SET impressions=?, clicks=?, views=?, vtr_percentage=? WHERE id=?");
            $insert_stmt = $mysqli->prepare("INSERT INTO report_data (user_id, report_date, campaign_name, impressions, clicks, views, vtr_percentage) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            if (($handle = fopen($file_tmp_path, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                    if ($is_header) {
                        $is_header = false;
                        continue;
                    }
                    
                    $date_from_file = $data[0];
                    $date_obj = DateTime::createFromFormat('d/m/Y', $date_from_file);
                    
                    if ($date_obj === false || empty($data[1])) {
                        $failed_count++;
                        continue;
                    }

                    $report_date = $date_obj->format('Y-m-d');
                    $campaign_name = $data[1];
                    $impressions = (int) $data[2];
                    $clicks = (int) $data[3];
                    $views = (int) $data[4];

                    $vtr_percentage = ($impressions > 0) ? ($views / $impressions) * 100 : 0;

                    $check_stmt->bind_param("iss", $user_id, $report_date, $campaign_name);
                    $check_stmt->execute();
                    $result = $check_stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $existing_row = $result->fetch_assoc();
                        $existing_id = $existing_row['id'];
                        $update_stmt->bind_param("iiidi", $impressions, $clicks, $views, $vtr_percentage, $existing_id);
                        $update_stmt->execute();
                        $updated_count++;
                    } else {
                        $insert_stmt->bind_param("issiiid", $user_id, $report_date, $campaign_name, $impressions, $clicks, $views, $vtr_percentage);
                        $insert_stmt->execute();
                        $inserted_count++;
                    }
                }
                fclose($handle);

                $check_stmt->close();
                $update_stmt->close();
                $insert_stmt->close();

                $action_message = "<div class='notice success'>Bulk process complete. <br> New data inserted: $inserted_count <br> Existing data updated: $updated_count <br> Failed rows: $failed_count</div>";

            } else {
                $action_message = '<div class="notice error">Error: Could not open the uploaded file.</div>';
            }

        } else {
            $action_message = '<div class="notice error">Invalid file type. Please upload a .csv file.</div>';
        }
    }
}

// Ambil daftar klien untuk dropdown
$clients_list = [];
$sql_clients = "SELECT id, nama_lengkap FROM users WHERE role = 'client' ORDER BY nama_lengkap ASC";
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
    <title>Bulk Input - Admin</title>
    <style>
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
        
        .main-content{flex-grow:1;padding:40px;margin-left:250px;}
        .main-content h1{font-size:36px;color:#2c3e50;margin-top:0;}
        a.back-link{color:#3498db;text-decoration:none;margin-bottom:20px;display:inline-block;font-weight:bold;}
        .upload-card{background-color:#f8f9fa;padding:30px;border-radius:8px;max-width:600px;}
        .upload-card h2{margin-top:0;}
        .input-group{margin-bottom:20px;}
        .input-group label{font-weight:bold;display:block;margin-bottom:8px;}
        .input-group select, .input-group input{width:100%;padding:10px;font-size:16px;border-radius:5px;border:1px solid #ccc;}
        .btn-upload{width:100%;padding:12px;font-size:18px;font-weight:bold;background-color:#2c3e50;color:white;border:none;border-radius:5px;cursor:pointer;}
        .instructions{margin-top:30px;background-color:#fff;padding:20px;border:1px solid #eee;border-radius:5px;}
        .instructions ul{padding-left:20px;}
        .instructions p { margin-top: 15px; }
        .template-link { font-weight: bold; color: #27ae60; text-decoration: none; }
        .template-link:hover { text-decoration: underline; }

        .notice{padding:15px;border-radius:5px;margin-top:20px;color:white;font-weight:bold;line-height:1.5;}
        .notice.success{background-color:#2ecc71;}
        .notice.error{background-color:#e74c3c;}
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
        <h1>Bulk Report Input</h1>

        <div class="upload-card">
            <h2>Upload Report File</h2>
            <form action="bulk_input.php" method="post" enctype="multipart/form-data">
                <div class="input-group">
                    <label for="user_id">Pick a Client</label>
                    <select name="user_id" id="user_id" required>
                        <option value="">-- Select Client --</option>
                        <?php foreach($clients_list as $client): ?>
                            <option value="<?php echo $client['id']; ?>"><?php echo htmlspecialchars($client['nama_lengkap']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label for="report_file">Select file (.csv only)</label>
                    <input type="file" name="report_file" id="report_file" accept=".csv" required>
                </div>
                <button type="submit" class="btn-upload">Upload and Process</button>
            </form>
            <?php if(!empty($action_message)) echo $action_message; ?>
        </div>

        <div class="instructions">
            <h3>Penting: Format File</h3>
            <ul>
                <li>Pastikan file Anda berformat <strong>.csv</strong> dan menggunakan pemisah titik koma (<strong>;</strong>).</li>
                <li>Baris pertama file akan dianggap sebagai header dan akan dilewati.</li>
                <li>Pastikan urutan kolom pada file Anda sesuai dengan format berikut:</li>
                <ol>
                    <li><strong>Kolom 1:</strong> Date (format: dd/mm/yyyy)</li>
                    <li><strong>Kolom 2:</strong> Campaign Name</li>
                    <li><strong>Kolom 3:</strong> Impression</li>
                    <li><strong>Kolom 4:</strong> Clicks</li>
                    <li><strong>Kolom 5:</strong> Views</li>
                </ol>
                <li>Data akan dicocokkan berdasarkan `Client`, `Date`, dan `Campaign Name`.</li>
            </ul>
            <p>
                Tidak yakin dengan formatnya? 
                <a href="bulk_input.php?download_template=1" class="template-link">Unduh Template CSV di Sini</a>.
            </p>
        </div>
    </main>
</body>
</html>