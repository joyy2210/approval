<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "approval");

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query untuk mengambil data dokumen dan kategori
$sql = "SELECT d.id AS document_id, d.user_id, d.document_name, d.document_path, d.uploaded_at, k.id AS kategori_id, k.nama_kategori 
        FROM documents d
        LEFT JOIN kategori k ON d.kategori_id = k.id
        ORDER BY d.uploaded_at DESC";

$result = $conn->query($sql);

// Cek hasil query
if (!$result) {
    die("Query error: " . $conn->error);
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
</head>
<body>

<div class="header">
    <span>Documents Admin</span>
</div>

<div class="sidebar">
    <div class="logo-container">
        <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
        <p class="company-name">Kemendikbudristek</p>
    </div>
    
    <div class="top-links">    
        <a href="documents_admin.php" class="active">
            <i class='bx bx-file-blank'></i> Documents Admin
        </a>
        <a href="update_status.php">
            <i class='bx bx-edit'></i> Manage Feedback
        </a>
        <a href="statistik.php">
            <i class='bx bx-bar-chart-square'></i> Reports
        </a>
        <a href="manage_users.php">
            <i class='bx bx-group'></i> Manage Users
        </a>
    </div>

    <!-- Bagian bawah sidebar -->
    <div class="bottom-links">
        <a href="akun.php"><i class="bx bx-user"></i> Akun</a>
        <a href="logout.php"><i class="bx bx-log-out"></i> Log Out</a>
    </div>
</div>


<div class="content">
    <h1>Documents Admin</h1>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="text-align: center;">Document ID</th> <!-- New Column for Document ID -->
                    <th style="text-align: center;">Document Name</th>
                    <th style="text-align: center;">Category</th> <!-- New Column for Category -->
                    <th style="text-align: center;">View</th>
                    <th style="text-align: center;">Uploaded At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['document_id']); ?></td> <!-- Display Document ID -->
                            <td><?php echo htmlspecialchars($row['document_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td> <!-- Display Category -->
                            <td>
                                <?php if (isset($row['document_path']) && in_array(pathinfo($row['document_path'], PATHINFO_EXTENSION), ['pdf', 'jpg', 'png'])): ?>
                                    <a href="<?php echo htmlspecialchars($row['document_path']); ?>" target="_blank" class="button">View</a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                           
                            <td><?php echo htmlspecialchars($row['uploaded_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No documents found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
         </table>
        
    </div>
</div>
</body>
</html>