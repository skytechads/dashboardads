<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Client Portal</title>
    <style>
        /* Mengatur dasar halaman */
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Kontainer utama untuk form login */
        .login-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        /* Logo */
        .logo {
            max-width: 150px;
            margin-bottom: 30px;
        }

        /* Input fields (Username & Password) */
        .input-field {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 30px; /* Membuat sudut sangat bulat */
            box-sizing: border-box; /* Agar padding tidak menambah lebar */
            font-size: 16px;
            text-align: center;
        }

        .input-field:focus {
            border-color: #5D9EC3;
            outline: none;
        }

        /* Tombol Login */
        .login-button {
            width: 100%;
            padding: 15px;
            border-radius: 30px; /* Membuat sudut sangat bulat */
            border: none;
            background-color: #5D9EC3; /* Warna biru dari desain */
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-button:hover {
            background-color: #4a7c9b; /* Warna biru sedikit lebih gelap saat hover */
        }
    </style>
</head>
<body>

    <div class="login-container">
        <img src="logo.png" alt="Skytech Logo" class="logo">

        <?php 
        // Cek apakah ada pesan error dari proses_login.php
        if(isset($_SESSION['login_error'])){
            // Tampilkan pesan error
            echo '<p style="color: red; text-align: center; font-weight: bold;">' . $_SESSION['login_error'] . '</p>';
            // Hapus pesan error agar tidak muncul lagi jika halaman di-refresh
            unset($_SESSION['login_error']);
        }
        ?>
        <form action="proses_login.php" method="POST"><form action="proses_login.php" method="POST">
            <input type="text" name="username" class="input-field" placeholder="Username" required>
            <input type="password" name="password" class="input-field" placeholder="Password" required>
            <button type="submit" class="login-button">Login</button>
        </form>
    </div>

</body>
</html>