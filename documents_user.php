<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "approval");

// Cek koneksi yang disangkutin
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Hapus dokumen yang lebih dari 24 jam
$deleteStmt = $conn->prepare("SELECT id, document_path FROM documents WHERE TIMESTAMPDIFF(HOUR, uploaded_at, NOW()) >= 24");
$deleteStmt->execute();
$deleteResult = $deleteStmt->get_result();

while ($doc = $deleteResult->fetch_assoc()) {
    $filePath = $doc['document_path'];

    // Hapus file dari sistem jika ada
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    // Hapus data dari database
    $del = $conn->prepare("DELETE FROM documents WHERE id = ?");
    $del->bind_param("i", $doc['id']);
    $del->execute();
}

// Ambil user_id dari sesi
$userId = $_SESSION['user_id'];

// Query untuk mengambil dokumen milik user + kategori
$stmt = $conn->prepare("SELECT d.id, d.document_name, d.document_path, d.uploaded_at, k.nama_kategori
                        FROM documents d
                        LEFT JOIN kategori k ON d.kategori_id = k.id
                        WHERE d.user_id = ?
                        ORDER BY d.uploaded_at DESC");
$stmt->bind_param("i", $userId);  // Bind user_id
$stmt->execute();
$result = $stmt->get_result(); // Ambil hasil query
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
    <span>Document User</span>

    <!-- Tambahkan Menu Dropdown User -->
    <div class="header-links">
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
        <a href="documents.php">
            <i class='bx bxs-file-doc'></i> Documents
        </a>
        <a href="documents_user.php" class="active">
            <i class='bx bx-file'></i> Documents User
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
    <h1>Your Uploaded Documents</h1>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="text-align: center;">Document ID</th>
                    <th style="text-align: center;">Document Name</th>
                    <th style="text-align: center;">Category</th> <!-- Tambahkan kolom Kategori -->
                    <th style="text-align: center;">View</th>
                    <th style="text-align: center;">Download</th>
                    <th style="text-align: center;">Uploaded At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['document_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori'] ?? 'Unknown'); ?></td> <!-- Tampilkan kategori -->
                            <td>
                                <?php if (isset($row['document_path']) && in_array(pathinfo($row['document_path'], PATHINFO_EXTENSION), ['pdf', 'jpg', 'png'])): ?>
                                    <a href="<?php echo htmlspecialchars($row['document_path']); ?>" target="_blank" class="button">View</a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="download.php?file=<?php echo urlencode(basename($row['document_path'])); ?>" class="button">Download</a>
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
