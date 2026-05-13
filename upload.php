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

/* ───── Ambil id kategori dari URL ───── */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo "<script>alert('ID Kategori tidak valid atau tidak tersedia.'); window.history.back();</script>";
    exit();
}

/* ───── Ambil nama kategori ───── */
$stmt = $pdo->prepare("SELECT nama_kategori FROM kategori WHERE id = ?");
$stmt->execute([$id]);
$categoryName = $stmt->fetchColumn();
if (!$categoryName) {
    echo "<script>alert('Kategori tidak ditemukan.'); window.history.back();</script>";
    exit();
}

/* ───── Proses upload file ───── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId   = $_SESSION['user_id'];
    $fileName = $_FILES['fileToUpload']['name'];
    $fileTmp  = $_FILES['fileToUpload']['tmp_name'];
    $fileType = mime_content_type($fileTmp);

    /* Validasi PDF */
    if ($fileType !== 'application/pdf') {
        echo "<script>alert('Hanya file PDF yang diperbolehkan!'); window.history.back();</script>";
        exit();
    }

    /* Validasi panjang nama */
    if (strlen($fileName) > 255) {
        echo "<script>alert('Nama file terlalu panjang.'); window.history.back();</script>";
        exit();
    }

    /* Folder tujuan */
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    /* Pastikan nama file aman */
    $filePath = $uploadDir . basename($fileName);

    if (move_uploaded_file($fileTmp, $filePath)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO upload_queue (user_id, document_name, document_path, kategori_id, status) 
                 VALUES (?, ?, ?, ?, 'Pending')"
            );
            $stmt->execute([$userId, $fileName, $filePath, $id]);

            header("Location: upload_queue.php");
            exit();
        } catch (PDOException $e) {
            echo "<script>alert('Gagal menyimpan informasi file ke database: {$e->getMessage()}'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah file. Pastikan folder memiliki izin yang benar.'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload <?php echo htmlspecialchars($categoryName); ?></title>
    <link rel="stylesheet" href="upload document3.css">
    <style>
        /* ─── Tambahan kecil untuk tombol kembali ─── */
        .header{position:relative;}      /* pastikan kontainer berposisi relatif */
        .back-btn{
            position:absolute;
            left:1rem;
            top:50%;
            transform:translateY(-50%);
            font-size:1.5rem;
            text-decoration:none;
            color:inherit;
        }
        .back-btn:hover{opacity:.7;}
    </style>
</head>
<body>
    <div class="header">
        <!-- Tombol kembali -->
        <a href="documents.php" class="back-btn" title="Kembali ke daftar dokumen">&#8592;</a>
        Upload Document - <?php echo htmlspecialchars($categoryName); ?>
    </div>

    <div class="content">
        <h1>Upload <?php echo htmlspecialchars($categoryName); ?></h1>
        <form action="upload.php?id=<?php echo urlencode($id); ?>" method="post" enctype="multipart/form-data">
            <label for="fileToUpload">Pilih file (PDF):</label>
            <input type="file" name="fileToUpload" id="fileToUpload" accept="application/pdf" required>
            <input type="submit" value="Unggah File">
        </form>
    </div>
</body>
</html>
