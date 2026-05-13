<?php
// Halaman setelah proses stamping selesai (stamped_result.php)

session_start();

$file = $_GET['file'] ?? null; // Nama file hasil stamping yang dikirim sebagai parameter
if (!$file) {
    echo 'File hasil stamping tidak ditemukan.';
    exit();
}

// Pastikan file berada di folder 'uploads' dan ada
$file_path = 'uploads/' . basename($file);
if (!file_exists($file_path)) {
    echo 'File hasil stamping tidak ditemukan.';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stamped PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }

        .container h2 {
            margin-bottom: 20px;
            font-size: 18px;
            color: #333;
        }

        .main-button {
            background-color: #e53935;
            color: #fff;
            padding: 12px 24px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin: 10px auto;
            text-decoration: none;
            width: 200px;
        }

        .main-button i {
            margin-right: 8px;
        }

        .icon-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }

        .icon-button {
            background-color: #e53935;
            color: #fff;
            border: none;
            border-radius: 50%;
            padding: 12px;
            font-size: 18px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            position: relative;
        }

        .icon-button:hover {
            background-color: #d32f2f;
        }

        /* Tooltip hanya untuk tombol dengan class .back-button */
        .back-button:hover::after {
            content: "Kembali ke documents";
            position: absolute;
            top: -40px;
            background-color: #333;
            color: #fff;
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 4px;
            white-space: nowrap;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateX(-50%);
            left: 50%;
            z-index: 1;
        }

        .back-button:hover::before {
            content: "";
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: #333 transparent transparent transparent;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Stempel berhasil diterapkan pada file PDF</h2>

        <!-- Tombol utama untuk unduh PDF -->
        <a href="<?php echo htmlspecialchars($file_path); ?>" class="main-button" target="_blank">
            <i class='bx bx-download'></i> Cetak PDF
        </a>

        <!-- Tombol ikon lainnya -->
        <div class="icon-buttons">
            <!-- Tombol kembali ke daftar dokumen dengan tooltip -->
            <a href="documents.php" class="icon-button back-button">
                <i class='bx bx-arrow-back'></i>
            </a>
        </div>
    </div>
</body>
</html>
            