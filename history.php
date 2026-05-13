<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "approval");

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Proses penghapusan dokumen jika ada permintaan
if (isset($_POST['delete']) && isset($_POST['document_id'])) {
    $document_id = intval($_POST['document_id']);
    $sql_delete = "DELETE FROM documents WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("ii", $document_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// Query untuk mengambil data dokumen milik user yang sedang login
$sql = "SELECT id, user_id, document_name, document_path, uploaded_at 
        FROM documents 
        WHERE user_id = ? 
        ORDER BY uploaded_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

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

<div class="content1">
    <div class="back-button">
        <a href="home.php" class="button">Back</a>
    </div>
    <h1>History Documents</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Document Name</th>
                    <th>View</th>
                    <th>Download</th>
                    <th>Uploaded At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['document_name']); ?></td>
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
                            <td>
                                <form method="POST" onsubmit="return confirmDelete();">
                                    <input type="hidden" name="document_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete" value="1" class="button">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No documents found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function confirmDelete() {
        return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');
    }
</script>

<?php $conn->close(); ?>
</body>
</html>
