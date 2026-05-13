<?php
// Koneksi ke database menggunakan PDO
$host = 'localhost'; // Sesuaikan dengan host database Anda
$db = 'approval';    // Nama database Anda
$user = 'root';      // Username database Anda
$pass = '';          // Password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}

$file = $_GET['file'] ?? null;

if (!$file) {
    echo 'Tidak ada file yang ditentukan.';
} else {
    $filePath = 'uploads/' . basename($file); // Sesuaikan dengan path ke file Anda

    if (file_exists($filePath)) {
        // Set headers untuk mendownload file
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($filePath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        echo 'File tidak ditemukan.';
    }
}
?>
