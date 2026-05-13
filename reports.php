<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

$host = 'localhost';
$dbname = 'approval';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle submit feedback
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['description'])) {
        $description = $_POST['description'];

        $stmt = $pdo->prepare("
            INSERT INTO feedback (user_id, description, status, created_at, notified_resolved)
            VALUES (:user_id, :description, 'pending', NOW(), 0)
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':description' => $description
        ]);

        echo "<script>alert('Feedback berhasil dikirim!'); window.location.href='reports.php';</script>";
        exit;
    }

    // Handle marking resolved feedback as notified
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notified_resolved'])) {
        $stmt = $pdo->prepare("UPDATE feedback SET notified_resolved = 1 WHERE user_id = :user_id AND status = 'resolved'");
        $stmt->execute([':user_id' => $userId]);
        exit;
    }

    // Fetch resolved feedbacks (not notified)
    $stmt = $pdo->prepare("
        SELECT * FROM feedback 
        WHERE user_id = :user_id AND status = 'resolved' AND notified_resolved = 0
        ORDER BY created_at DESC
    ");
    $stmt->execute([':user_id' => $userId]);
    $resolvedFeedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all feedbacks
    $stmt = $pdo->prepare("
        SELECT * FROM feedback 
        WHERE user_id = :user_id
        ORDER BY created_at DESC
    ");
    $stmt->execute([':user_id' => $userId]);
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Feedback</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
    <style>
        .popup-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: fadeInOut 4s ease forwards;
        }
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(-10px); }
            10%, 90% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-10px); }
        }
    </style>
</head>
<body>
<header>
    <nav><div class="logo"></div></nav>
    <div class="header"><div class="header-title">Feedback</div></div>
</header>

<div class="sidebar">
    <div class="logo-container">
        <img src="images/kemendik.png" alt="Logo Perusahaan" class="company-logo">
        <p class="company-name">Kemendikbudristek</p>
    </div>
    <div class="top-links">
        <a href="home.php"><i class='bx bx-home-alt'></i> Home</a>
        <a href="documents.php"><i class='bx bxs-file-doc'></i> Documents</a>
        <a href="documents_user.php"><i class='bx bx-file'></i> Documents User</a>
        <a href="reports.php" class="active"><i class='bx bx-id-card'></i> Feedback</a>
    </div>
    <div class="bottom-links" style="margin-top: auto;">
        <a href="akun.php"><i class="bx bx-user"></i> Akun</a>
        <a href="logout.php"><i class="bx bx-log-out"></i> Log Out</a>
    </div>
</div>

<div class="container">
    <h1 align="center">Kirim Feedback Anda</h1>
    <form action="reports.php" method="POST">
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" placeholder="Tulis masukan atau masalah Anda..." required></textarea>
        </div>
        <button type="submit" class="btn">Kirim</button>
    </form>
</div>

<div class="container">
    <h2 align="center">Daftar Feedback Anda</h2>
    <table border="1" cellpadding="10" cellspacing="0">
    <thead>
    <tr>
        <th style="text-align: center;">Feedback ID</th> <!-- Kolom baru -->
        <th style="text-align: center;">Tanggal Request</th>
        <th style="text-align: center;">Deskripsi</th>
        <th style="text-align: center;">Status</th>
    </tr>
</thead>

<tbody>
    <?php if (!empty($feedbacks)): ?>
        <?php foreach ($feedbacks as $feedback): ?>
            <tr>
                <td style="text-align: center;"><?= htmlspecialchars($feedback['feedback_id']); ?></td> <!-- Tambahan -->
                <td><?= htmlspecialchars(date('d-m-Y H:i:s', strtotime($feedback['created_at']))); ?></td>
                <td><?= htmlspecialchars($feedback['description']); ?></td>
                <td><?= $feedback['status'] === 'resolved' ? '✅ Resolved' : '⏳ ' . ucfirst($feedback['status']); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4" style="text-align: center;">Belum ada feedback</td></tr> <!-- colspan jadi 4 -->
    <?php endif; ?>
</tbody>

    </table>
</div>

<?php if (!empty($resolvedFeedbacks)): ?>
    <div class="popup-message">Beberapa feedback Anda telah ditandai sebagai Resolved.</div>
    <script>
        setTimeout(function() {
            fetch('reports.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'notified_resolved=1'
            });
        }, 500);

        setTimeout(function() {
            const message = document.querySelector('.popup-message');
            if (message) message.remove();
        }, 4000);
    </script>
<?php endif; ?>
</body>
</html>
