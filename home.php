<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <div class="logo"></div>
        </nav>
        <div class="header">
            <div class="header-title">Home</div>
        </div>
    </header>

    <div class="sidebar">
        <!-- Logo dan nama perusahaan -->
        <div class="logo-container">
            <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
            <p class="company-name">Kemendikbudristek</p>
        </div>

        <!-- Navigasi utama -->
        <div class="top-links">     
            <a href="home.php" class="active"><i class='bx bx-home-alt'></i> Home</a>
            <a href="documents.php"><i class='bx bxs-file-doc'></i> Documents</a>
            <a href="documents_user.php"><i class='bx bx-file'></i> Documents user</a>
            <a href="reports.php"><i class='bx bx-id-card'></i> Feedback</a>
        </div>    

        <!-- Navigasi bawah -->
        <div class="bottom-links" style="margin-top: auto;">
            <a href="akun.php"><i class="bx bx-user"></i> Akun</a>
            <a href="logout.php"><i class="bx bx-log-out"></i> Log Out</a>
        </div>
    </div>

    <div class="main-content">
        <div class="card">  
            <h2>Dashboard</h2>
            <p>Welcome to the approval application dashboard.</p>
        </div>
        <div class="card">
            <h2>Approval</h2>
            <p>List of your upcoming approval...</p>
        </div>
    </div>
</body>
</html>
