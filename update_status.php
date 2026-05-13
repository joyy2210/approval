<?php
$host = 'localhost';
$dbname = 'approval';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $feedbackId = $_POST['feedback_id'];
        $status = $_POST['status'];

        if ($status === 'resolved') {
            $stmt = $pdo->prepare("UPDATE feedback SET status = :status WHERE feedback_id = :feedback_id");
            $stmt->execute([
                ':status' => $status,
                ':feedback_id' => $feedbackId
            ]);
            echo "<script>alert('Status feedback berhasil diubah!'); window.location.href='update_status.php';</script>";
            exit;
        } else {
            echo "<script>alert('Status tidak valid.');</script>";
        }
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Feedback</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<div class="header">
    <span>Kelola Feedback</span>
</div>

<div class="sidebar">
    <div class="logo-container">
        <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
        <p class="company-name">Kemendikbudristek</p>
    </div>
    <div class="top-links">    
        <a href="documents_admin.php"><i class='bx bx-file-blank'></i> Documents Admin</a>
        <a href="update_status.php" class="active"><i class='bx bx-edit'></i> Manage Feedback</a>
        <a href="statistik.php"><i class='bx bx-bar-chart-square'></i> Reports</a>
        <a href="manage_users.php"><i class='bx bx-group'></i> Manage Users</a>
    </div>
    <div class="bottom-links">
        <a href="akun.php"><i class="bx bx-user"></i> Akun</a>
        <a href="logout.php"><i class="bx bx-log-out"></i> Log Out</a>
    </div>
</div>

<div class="container">
    <h1 align="center">Daftar Feedback Pengguna</h1>

    <?php
    try {
        $checkStmt = $pdo->query("SELECT COUNT(*) FROM feedback WHERE status != 'resolved'");
        $hasUnresolved = $checkStmt->fetchColumn() > 0;

        $stmt = $pdo->query("
            SELECT feedback_id, user_id, description, status, created_at
            FROM feedback
            ORDER BY created_at DESC
        ");

        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <thead>
                    <tr>
                        <th>Feedback ID</th>
                        <th>User ID</th>
                        <th>Tanggal Request</th>
                        <th>Deskripsi</th>
                        <th>Status</th>";

        if ($hasUnresolved) {
            echo "<th>Aksi</th>";
        }

        echo "      </tr>
                </thead>
                <tbody>";

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['feedback_id']}</td>
                    <td>{$row['user_id']}</td>
                    <td>" . htmlspecialchars(date('d-m-Y H:i:s', strtotime($row['created_at']))) . "</td>
                    <td>{$row['description']}</td>
                    <td>" . (
                        $row['status'] === 'resolved'
                            ? "<span class='status-locked'>✅ Resolved</span>"
                            : "⏳ Belum Selesai"
                    ) . "</td>";

            if ($hasUnresolved && $row['status'] !== 'resolved') {
                echo "<td>
                        <form action='update_status.php' method='POST'>
                            <input type='hidden' name='feedback_id' value='{$row['feedback_id']}'>
                            <input type='hidden' name='status' value='resolved'>
                            <button type='submit'>Resolved</button>
                        </form>
                      </td>";
            } elseif ($hasUnresolved) {
                echo "<td></td>";
            }

            echo "</tr>";
        }

        echo "</tbody></table>";

    } catch (PDOException $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
    ?>
</div>
</body>
</html>
