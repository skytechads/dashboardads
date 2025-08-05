<?php
// Memanggil file config.php (koneksi db dan session)
require_once "config.php";

// PENJAGA HALAMAN ADMIN
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: login.php?error=unauthorized");
    exit;
}

// --- LOGIKA UNTUK PROSES DATA (CREATE, UPDATE, DELETE) ---
$action_message = ''; // Variabel untuk menyimpan pesan notifikasi

// 1. PROSES TAMBAH KLIEN (CREATE) - DIPERBARUI
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_client'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $business_type = $_POST['business_type']; // Data baru
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'client';

    $sql = "INSERT INTO users (nama_lengkap, username, password, role, business_type) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("sssss", $nama_lengkap, $username, $hashed_password, $role, $business_type);
        if ($stmt->execute()) {
            $action_message = '<div class="notice success">Klien baru berhasil ditambahkan!</div>';
        } else {
            $action_message = '<div class="notice error">Error: Gagal menambahkan klien. Mungkin username sudah ada.</div>';
        }
        $stmt->close();
    }
}

// 2. PROSES HAPUS KLIEN (DELETE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_client'])) {
    $client_id = $_POST['client_id'];
    $sql = "DELETE FROM users WHERE id = ? AND role = 'client'";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $client_id);
        if ($stmt->execute()) {
            $action_message = '<div class="notice success">Klien berhasil dihapus.</div>';
        } else {
            $action_message = '<div class="notice error">Error: Gagal menghapus klien.</div>';
        }
        $stmt->close();
    }
}

// 3. PROSES EDIT KLIEN (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_client'])) {
    $client_id = $_POST['client_id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $business_type = $_POST['business_type']; // Data baru
    $new_password = $_POST['password'];

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama_lengkap = ?, username = ?, business_type = ?, password = ? WHERE id = ? AND role = 'client'";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("ssssi", $nama_lengkap, $username, $business_type, $hashed_password, $client_id);
        }
    } else {
        $sql = "UPDATE users SET nama_lengkap = ?, username = ?, business_type = ? WHERE id = ? AND role = 'client'";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("sssi", $nama_lengkap, $username, $business_type, $client_id);
        }
    }
    
    if (isset($stmt) && $stmt->execute()) {
        $action_message = '<div class="notice success">Data klien berhasil diperbarui.</div>';
    } else {
        $action_message = '<div class="notice error">Error: Gagal memperbarui data.</div>';
    }
    if (isset($stmt)) $stmt->close();
}


// --- AMBIL DATA KLIEN UNTUK DITAMPILKAN (READ) ---
$clients = [];
$sql = "SELECT id, nama_lengkap, username, created_at, business_type FROM users WHERE role = 'client' ORDER BY created_at DESC";
if ($result = $mysqli->query($sql)) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $clients[] = $row;
        }
        $result->free();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Access - Admin</title>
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
        .main-content{flex-grow:1;padding:40px;margin-left:250px}
        .main-content h1{font-size:36px;margin-top:0;color:#2c3e50}
        .card{background-color:#fff;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,.1);padding:25px;margin-bottom:30px}
        .form-group{margin-bottom:15px}
        .form-group label{display:block;font-weight:700;margin-bottom:5px;color:#333}
        .form-group input, .form-group select{width:100%;padding:10px;border-radius:5px;border:1px solid #ccc;box-sizing:border-box}
        .btn{padding:10px 20px;border:none;border-radius:5px;font-weight:700;cursor:pointer}
        .btn-primary{background-color:#3498db;color:#fff}
        .btn-danger{background-color:#e74c3c;color:#fff}
        .btn-secondary{background-color:#95a5a6;color:#fff}
        table{width:100%;border-collapse:collapse;margin-top:20px}
        table th,table td{border:1px solid #ddd;padding:12px;text-align:left}
        table th{background-color:#f2f2f2}
        table tr:nth-child(even){background-color:#f9f9f9}
        .action-buttons form{display:inline-block;margin-right:5px}
        .notice{padding:15px;border-radius:5px;margin-bottom:20px;color:#fff;font-weight:700}
        .notice.success{background-color:#2ecc71}
        .notice.error{background-color:#e74c3c}
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><div class="menu-icon">&#9776;</div></div>
        <nav>
            <a href="admin_dashboard.php">Home</a>
            <a href="reporting.php">Reporting</a>
            <a href="manage_report.php">Manage Report</a>
            <a href="manage_access.php" class="active">Manage Access</a>
            <a href="logout.php" class="sign-out">Sign Out</a>
        </nav>
        <img src="logo.png" alt="Logo" class="logo">
    </aside>

    <main class="main-content">
        <h1>Manage Client Access</h1>
        
        <?php echo $action_message; ?>

        <div class="card" id="form-card">
            <h2 id="form-title">Add New Client</h2>
            <form action="manage_access.php" method="POST" id="client-form">
                <input type="hidden" name="client_id" id="client_id">
                
                <div class="form-group">
                    <label for="nama_lengkap">Client's Full Name</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>

                <div class="form-group">
                    <label for="business_type">Business Type</label>
                    <select name="business_type" id="business_type" required>
                        <option value="YouTube">YouTube</option>
                        <option value="OTT">OTT</option>
                    </select>
                </div>

                <div class="form-group" id="password-group">
                    <label for="password" id="password-label">Password</label> 
                    <input type="password" name="password" id="password" required>
                </div>
                
                <button type="submit" name="add_client" id="submit-button" class="btn btn-primary">Add Client</button>
                <button type="button" id="cancel-edit-btn" class="btn btn-secondary" style="display:none;">Cancel Edit</button>
            </form>
        </div>

        <div class="card">
            <h2>Existing Clients</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Business Type</th>
                        <th>Date Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clients)): ?>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?php echo $client['id']; ?></td>
                                <td><?php echo htmlspecialchars($client['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($client['username']); ?></td>
                                <td><?php echo htmlspecialchars($client['business_type']); ?></td>
                                <td><?php echo date('d M Y', strtotime($client['created_at'])); ?></td>
                                <td class="action-buttons">
                                    <button class="btn btn-secondary" onclick="editClient(
                                        '<?php echo $client['id']; ?>', 
                                        '<?php echo htmlspecialchars(addslashes($client['nama_lengkap'])); ?>', 
                                        '<?php echo htmlspecialchars(addslashes($client['username'])); ?>',
                                        '<?php echo htmlspecialchars($client['business_type']); ?>'
                                    )">Edit</button>
                                    
                                    <form action="manage_access.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this client? This action cannot be undone.');">
                                        <input type="hidden" name="client_id" value="<?php echo $client['id']; ?>">
                                        <button type="submit" name="delete_client" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No client accounts found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const formTitle = document.getElementById('form-title');
        const clientForm = document.getElementById('client-form');
        const submitButton = document.getElementById('submit-button');
        const cancelEditBtn = document.getElementById('cancel-edit-btn');
        const passwordGroup = document.getElementById('password-group');
        const passwordLabel = document.getElementById('password-label');
        const clientIdField = document.getElementById('client_id');
        const nameField = document.getElementById('nama_lengkap');
        const usernameField = document.getElementById('username');
        const passwordField = document.getElementById('password');
        const businessTypeField = document.getElementById('business_type');

        function editClient(id, nama, username, businessType) {
            document.getElementById('form-card').scrollIntoView({ behavior: 'smooth' });
            formTitle.innerText = 'Edit Client Data';
            submitButton.innerText = 'Update Client';
            submitButton.name = 'update_client';

            clientIdField.value = id;
            nameField.value = nama;
            usernameField.value = username;
            businessTypeField.value = businessType;

            passwordGroup.style.display = 'block';
            passwordLabel.innerText = 'New Password (leave blank if no change)';
            passwordField.value = '';
            passwordField.placeholder = 'Enter new password to change';
            passwordField.required = false;

            cancelEditBtn.style.display = 'inline-block';
        }

        cancelEditBtn.addEventListener('click', function() {
            formTitle.innerText = 'Add New Client';
            submitButton.innerText = 'Add Client';
            submitButton.name = 'add_client';
            clientForm.reset(); 
            clientIdField.value = '';

            passwordGroup.style.display = 'block';
            passwordLabel.innerText = 'Password';
            passwordField.placeholder = '';
            passwordField.required = true;

            this.style.display = 'none';
        });
    </script>
</body>
</html>