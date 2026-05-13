<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$host = 'localhost';
$db   = 'approval';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}

/* ───────── Ambil data user ───────── */
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ───────── Proses form ───────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Update profil (nama‑nip‑alamat)
    if (isset($_POST['update_profile'])) {
        $nama   = $_POST['nama'];
        $nip    = $_POST['nip'];
        $alamat = $_POST['alamat'];

        $update = $pdo->prepare("
            UPDATE users 
            SET nama = :nama, nip = :nip, alamat = :alamat
            WHERE user_id = :user_id
        ");
        $update->execute([
            'nama'    => $nama,
            'nip'     => $nip,
            'alamat'  => $alamat,
            'user_id' => $_SESSION['user_id']
        ]);
    }

    // Update email
    if (isset($_POST['update_email'])) {
        $email  = $_POST['email'];
        $update = $pdo->prepare("UPDATE users SET email = :email WHERE user_id = :user_id");
        $update->execute([
            'email'   => $email,
            'user_id' => $_SESSION['user_id']
        ]);
    }

    header("Location: akun.php"); // refresh
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - Kemendikbudristek</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --accent-color: #e74c3c;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --light-bg: #f5f7fa;
            --card-bg: #ffffff;
            --text-color: #2c3e50;
            --text-muted: #7f8c8d;
            --border-radius: 12px;
            --box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--text-color);
            line-height: 1.6;
            padding: 0;
            margin: 0;
            min-height: 100vh;
        }
        
        /* Header styles */
        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem 0;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .header h1 {
            font-size: 2rem;
            margin: 0;
            position: relative;
        }
        
        .header:after {
            content: "";
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 20px solid var(--secondary-color);
        }
        
        .account-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .account-dashboard {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            padding-bottom: 1rem;
        }
        
        .card-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            margin-right: 0.5rem;
        }
        
        .card-info {
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            width: 120px;
            color: var(--text-muted);
            flex-shrink: 0;
        }
        
        .info-value {
            flex-grow: 1;
            color: var(--text-color);
        }
        
        .info-value a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .info-value a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }
        
        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .role-admin {
            background-color: var(--accent-color);
            color: white;
        }
        
        .role-user {
            background-color: var(--primary-color);
            color: white;
        }
        
        .edit-button {
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        
        .edit-button i {
            margin-right: 0.5rem;
        }
        
        .edit-button:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            width: 500px;
            max-width: 90%;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .modal-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin: 0;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .close-btn:hover {
            color: var(--accent-color);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-muted);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        .form-control::placeholder {
            color: #b2bec3;
        }
        
        .submit-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .submit-btn:hover {
            background-color: var(--secondary-color);
        }
        
        /* Decorative elements */
        .card-decoration {
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(52, 152, 219, 0.05));
            border-radius: 0 var(--border-radius) 0 50%;
            z-index: 0;
        }
        
        .card > * {
            position: relative;
            z-index: 1;
        }
        
        /* Email card specific */
        .email-card {
            background: linear-gradient(45deg, rgba(52, 152, 219, 0.05), rgba(41, 128, 185, 0.1));
        }
        
        .email-card .card-decoration {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(231, 76, 60, 0.05));
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 1rem 0;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .card {
                padding: 1.2rem;
            }
            
            .card-title {
                font-size: 1.1rem;
            }
            
            .info-label {
                width: 100px;
                font-size: 0.9rem;
            }
            
            .info-value {
                font-size: 0.9rem;
            }
            
            .edit-button {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .header:after {
                bottom: -10px;
                border-left: 10px solid transparent;
                border-right: 10px solid transparent;
                border-top: 10px solid var(--secondary-color);
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .edit-button {
                align-self: flex-end;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 0.25rem;
            }
            
            .modal-content {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="header"><h1><i class="fas fa-user-circle"></i> Akun Saya</h1></div>

<div class="account-container">
  <div class="account-dashboard">

    <!-- ────── Kartu Profil ────── -->
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-id-card"></i> Profil</h2>
        <button class="edit-button" onclick="openModal('editProfileModal')">
          <i class="fas fa-edit"></i> Edit
        </button>
      </div>

      <div class="card-info">
        <div class="info-item">
          <div class="info-label">Nama</div>
          <div class="info-value"><?= htmlspecialchars($user['nama']); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">NIP</div>
          <div class="info-value"><?= htmlspecialchars($user['nip']); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">Role</div>
          <div class="info-value">
            <span class="role-badge role-<?= $user['role']=='admin'?'admin':'user'; ?>">
              <?= htmlspecialchars($user['role']); ?>
            </span>
          </div>
        </div>
        <?php if (!empty($user['alamat'])): ?>
        <div class="info-item">
          <div class="info-label">Alamat</div>
          <div class="info-value"><?= htmlspecialchars($user['alamat']); ?></div>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ────── Kartu Email ────── -->
    <div class="card email-card">
      <div class="card-header">
        <h2 class="card-title"><i class="fas fa-envelope"></i> Email</h2>
        <button class="edit-button" onclick="openModal('editEmailModal')">
          <i class="fas fa-edit"></i> Edit
        </button>
      </div>
      <div class="card-info">
        <div class="info-item">
          <div class="info-label">Email</div>
          <div class="info-value">
            <a href="mailto:<?= htmlspecialchars($user['email']); ?>">
              <?= htmlspecialchars($user['email']); ?>
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ────── Modal Edit Profil ────── -->
<div id="editProfileModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title">Edit Profil</h3>
      <button class="close-btn" onclick="closeModal('editProfileModal')">&times;</button>
    </div>
    <form method="post">
      <input type="hidden" name="update_profile" value="1">
      <div class="form-group">
        <label class="form-label">Nama</label>
        <input class="form-control" name="nama" value="<?= htmlspecialchars($user['nama']); ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">NIP</label>
        <input class="form-control" name="nip" value="<?= htmlspecialchars($user['nip']); ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Alamat</label>
        <input class="form-control" name="alamat" value="<?= htmlspecialchars($user['alamat']??''); ?>" required>
      </div>
      <button class="submit-btn">Simpan Perubahan</button>
    </form>
  </div>
</div>

<!-- ────── Modal Edit Email ────── -->
<div id="editEmailModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title">Edit Email</h3>
      <button class="close-btn" onclick="closeModal('editEmailModal')">&times;</button>
    </div>
    <form method="post">
      <input type="hidden" name="update_email" value="1">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
      </div>
      <button class="submit-btn">Simpan Perubahan</button>
    </form>
  </div>
</div>

<script>
function openModal(id){document.getElementById(id).style.display='flex';document.body.style.overflow='hidden';}
function closeModal(id){document.getElementById(id).style.display='none';document.body.style.overflow='auto';}
window.onclick=function(e){document.querySelectorAll('.modal').forEach(m=>{if(e.target===m){m.style.display='none';document.body.style.overflow='auto';}});}
</script>
</body>
</html>