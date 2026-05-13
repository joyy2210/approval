<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
$host = 'localhost';
$db = 'approval';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Styling */
        .category-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }
        .category {
            cursor: pointer;
            padding: 20px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
            width: 150px;
        }
        .category:hover {
            background-color: #f0f0f0;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .category i {
            font-size: 40px;
            color: #333;
        }
        .category h2 {
            margin: 10px 0;
        }
        #uploadFormContainer {
            display: none;
            margin-top: 20px;
            text-align: center;
        }
    </style>
    <script>
        function showUploadForm(docType) {
            document.getElementById('uploadFormContainer').style.display = 'block';
            document.getElementById('docType').textContent = docType;
            document.getElementById('category').value = docType;
        }
    </script>
</head>
<body>
<header>
        <nav>
        <div class="logo"></div>
            </nav>
            <div class="header">
    <div class="header-title">Kategori Dokumen</div>
    <div class="header-links">
        <!-- Menu yang muncul saat hover -->
       
    </div>
</div>


<div class="sidebar">
<div class="logo-container">
    <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
    <p class="company-name">Kemendikbudristek</p>
</div>
    <div class="top-links">     
        <a href="home.php">
            <i class='bx bx-home-alt'></i> Home
        </a>
        <a href="documents.php" class="active">
            <i class='bx bxs-file-doc'></i> Documents
        </a>
        <a href="documents_user.php">
            <i class='bx bx-file'></i> Documents user
        </a>
        <a href="reports.php">
            <i class='bx bx-id-card'></i> Feedback
        </a>
    </div>
     
    <!-- Navigasi bawah -->
    <div class="bottom-links" style="margin-top: auto;">
            <a href="akun.php"><i class="bx bx-user"></i> Akun</a>
            <a href="logout.php"><i class="bx bx-log-out"></i> Log Out</a>
    </div>
    
</div>

<div class="content">
    <h1>Pilih Kategori Dokumen</h1>

    <div class="category-container">
    <div class="category" onclick="redirectToUpload('5')">
        <i class='bx bx-file'></i>
        <h2>MoU</h2>
        <p>Klik untuk mengunggah MoU</p>
    </div>
    <div class="category" onclick="redirectToUpload('6')">
        <i class='bx bx-file'></i>
        <h2>Notula</h2>
        <p>Klik untuk mengunggah Notula</p>
    </div>
   
    <div class="category" onclick="redirectToUpload('8')">
        <i class='bx bx-file'></i>
        <h2>Surat Tugas</h2>
        <p>Klik untuk mengunggah Surat Tugas</p>
    </div>
    <div class="category" onclick="redirectToUpload('9')">
        <i class='bx bx-file'></i>
        <h2>Lainnya</h2>
        <p>Klik untuk mengunggah File Lainnya</p>
    </div>
</div>

<script>
    function redirectToUpload(id) {
        window.location.href = `upload.php?id=${id}`;
    }
</script>
    </div>
</div>

</body>
</html>
