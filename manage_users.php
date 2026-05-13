<?php
session_start();
include('db.php');

// Cek apakah admin sudah login berdasarkan role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Proses penghapusan pengguna
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $user_id = intval($_POST['user_id']); // Mengambil ID pengguna yang ingin dihapus

    // Query untuk menghapus pengguna berdasarkan user_id
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id); // Menyiapkan query dengan parameter user_id

    if ($stmt->execute()) {
        // Jika berhasil menghapus pengguna
        $message = "Pengguna berhasil dihapus.";
    } else {
        // Jika gagal menghapus pengguna
        $message = "Gagal menghapus pengguna.";
    }
}

// Query daftar pengguna terdaftar
$result = $conn->query("SELECT user_id, nama, email, created_at FROM users WHERE role = 'user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<div class="header">
    <span>Manage Users</span>
    <!-- Dropdown -->
    <div class="header-links">
        
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
<div class="logo-container">
    <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
    <p class="company-name">Kemendikbudristek</p>
</div>
<div class="top-links">    
        <a href="documents_admin.php" >
            <i class='bx bx-file-blank'></i> Documents Admin
        </a>
        <a href="update_status.php">
            <i class='bx bx-edit'></i> Manage Feedback
        </a>
        <a href="statistik.php">
            <i class='bx bx-bar-chart-square'></i> Reports
        </a>
        <a href="manage_users.php" class="active">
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
    <h1>Manajemen Pengguna</h1>

    <table>
        <thead>
        <tr>
            <th style="text-align: center;">User ID</th>
            <th style="text-align: center;">Nama Pengguna</th>
            <th style="text-align: center;">Email</th>
            <th style="text-align: center;">Tanggal Bergabung</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                <td>
                    <!-- Form untuk menghapus pengguna -->
                    <form method="POST" onsubmit="return confirmDelete();">
                        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                        <button type="submit" name="delete" class="button">Hapus</button>
                    </form>

                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


<script>
    // Fungsi konfirmasi sebelum menghapus pengguna
    function confirmDelete() {
        return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');
    }
</script>

</body>
</html>
