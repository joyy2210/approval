<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Koneksi ke database
    $host = 'localhost';
    $db = 'approval';
    $user = 'root';
    $pass = '';
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Ambil path dokumen dari database
        $stmt = $pdo->prepare("SELECT document_path FROM documents WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($doc) {
            // Hapus dokumen dari server
            if (file_exists($doc['document_path'])) {
                unlink($doc['document_path']);
            }

            // Hapus dokumen dari database
            $stmt = $pdo->prepare("DELETE FROM documents WHERE id = :id");
            $stmt->execute(['id' => $id]);

            header("Location: documents.php");
            exit;
        } else {
            echo "Document not found.";
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    echo "No document ID specified.";
}
?>
