<?php
session_start();

$host = 'localhost';
$db = 'approval';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = trim($_POST['nip']);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'user'; // Paksa role menjadi user

    if (empty($nip) || empty($nama) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Semua kolom harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi kata sandi tidak cocok!";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE nip = :nip OR email = :email");
        $stmt->execute(['nip' => $nip, 'email' => $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $error = "NIP atau email sudah terdaftar!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nip, nama, email, password, role, created_at) 
                                   VALUES (:nip, :nama, :email, :password, :role, NOW())");
            $stmt->execute([
                'nip' => $nip,
                'nama' => $nama,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]);

            $success = "Registrasi berhasil! Silakan login.";
            header("refresh:2;url=login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Kemendikbudristek</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --success-color: #2ecc71;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px;
        }
        
        .container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .left-panel {
            flex: 1;
            background-color: var(--primary-color);
            padding: 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .left-panel::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: 0;
        }
        
        .left-panel img {
            width: 150px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .left-panel h1 {
            font-size: 28px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .left-panel p {
            font-size: 16px;
            line-height: 1.6;
            text-align: center;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .features {
            list-style: none;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }
        
        .features li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .features li i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .right-panel {
            flex: 1.2;
            padding: 40px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h2 {
            font-size: 24px;
            color: var(--dark-color);
            margin-bottom: 10px;
        }
        
        .register-header p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #95a5a6;
        }
        
        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .input-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        .role-selection {
            margin-bottom: 20px;
        }
        
        .role-selection label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .role-options {
            display: flex;
            gap: 20px;
        }
        
        .role-option {
            flex: 1;
            position: relative;
        }
        
        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .role-option label {
            display: block;
            background-color: #f3f4f6;
            border: 2px solid #e5e7eb;
            border-radius: 5px;
            padding: 12px;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .role-option input[type="radio"]:checked + label {
            border-color: var(--primary-color);
            background-color: rgba(52, 152, 219, 0.1);
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .error-message {
            background-color: #fdedec;
            color: var(--accent-color);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid var(--accent-color);
        }
        
        .success-message {
            background-color: #eafaf1;
            color: var(--success-color);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid var(--success-color);
        }
        
        .btn-register {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .btn-register:hover {
            background-color: var(--secondary-color);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #7f8c8d;
        }
        
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: bold;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .left-panel {
                padding: 30px 20px;
            }
            
            .right-panel {
                padding: 30px 20px;
            }
            
            .role-options {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <img src="images/kemendik.png" alt="Kemendikbudristek Logo">
            <h1>Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi</h1>
            <p>Sistem Manajemen Dokumen dan Persetujuan</p>
        </div>
        <div class="right-panel">
            <div class="register-header">
                <h2>Buat Akun Baru</h2>
                <p>Silakan lengkapi data diri Anda dengan benar</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="input-group">
                    <i class="fas fa-id-card"></i>
                    <input type="text" id="nip" name="nip" placeholder="Nomor Induk Pegawai (NIP)" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="nama" name="nama" placeholder="Nama Lengkap" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Alamat Email" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Kata Sandi" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-check-circle"></i>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Kata Sandi" required>
                </div>

                <!-- Hapus pilihan role, karena default-nya langsung "user" -->
                <button type="submit" class="btn-register">DAFTAR SEKARANG</button>

                <div class="login-link">
                    Sudah memiliki akun? <a href="login.php">Masuk</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>