<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require('vendor/setasign/fpdf/fpdf.php'); // Pastikan path ke file FPDF sesuai dengan struktur project Anda

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "approval");

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Jika tombol report ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_all'])) {
    // Query untuk mengambil dokumen berdasarkan kategori
    $query = "
    SELECT k.nama_kategori, d.document_name, d.uploaded_at
    FROM kategori k
    INNER JOIN documents d ON d.kategori_id = k.id
    WHERE d.document_name IS NOT NULL
    ORDER BY k.nama_kategori, d.uploaded_at
";

    $result = $conn->query($query);

    // Buat PDF
    class PDF extends FPDF {
        // Footer method
        function Footer() {
            // Set posisi di bawah halaman
            $this->SetY(-15); // Mengatur posisi Y sedikit lebih tinggi dari bagian bawah
            $this->SetX(10);  // Mengatur posisi X untuk garis

            // Menambahkan garis tebal di bagian bawah halaman
            $this->SetLineWidth(0.5); // Menentukan ketebalan garis
            $this->Line(10, $this->GetY(), 200, $this->GetY()); // Membuat garis dari kiri ke kanan pada posisi Y saat ini
            $this->Ln(5); // Menambahkan jarak setelah garis

            // Menambahkan teks di bawah garis kiri
            $this->SetFont('Arial', '', 10); // Mengatur font untuk teks
            $this->SetX(10); // Mengatur posisi X ke kiri
            $this->Cell(0, 5, 'Direktorat Kemitraan Penyelarasan Dunia Usaha Dunia Industri.', 0, 1, 'L'); // Teks di bawah garis

            // Menambahkan nomor halaman
            $this->SetFont('Arial', 'I', 10 ); // Mengatur font untuk nomor halaman
            $this->SetXY(170, -10); // Posisi halaman di kanan bawah
            $this->Cell(0, 5 , 'Page' . $this->PageNo() . ' of {nb}', 0, 0, 'C'); // Menampilkan halaman
        }
    }

    // Membuat objek PDF
    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->AliasNbPages(); // Alias untuk total halaman

    // Tambahkan logo dan nama instansi
    $pdf->Image('images/kemendik.png', 10, 10, 25); // Sesuaikan path dan ukuran logo

    // Geser nama instansi ke posisi yang diinginkan
    $xOffset = 35; // Nilai offset X untuk menggeser nama instansi
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetX($xOffset); // Mengatur posisi X untuk nama instansi
    $pdf->Cell(0, 14, 'Direktorat Kemitraan Penyelarasan Dunia Usaha Dunia Industri', 0, 1, 'L');
    $pdf->Ln(-5); // Tambahkan jarak setelah nama instansi

    // Tambahkan alamat dengan posisi tengah
    $pdf->SetFont('Arial', '', 12);
    $alamat = 'Gedung D Lt. 17, Jl. Jenderal Sudirman, Senayan Jakarta Pusat 10270';

    // Hitung posisi X agar alamat berada di tengah
    $alamatWidth = $pdf->GetStringWidth($alamat);
    $xPosition = (210 - $alamatWidth) / 2; // 210 adalah lebar halaman A4 dalam mm

    $pdf->SetX($xPosition); // Mengatur posisi X agar alamat di tengah
    $pdf->Cell($alamatWidth, 10, $alamat, 0, 1, 'C'); // Alamat kementerian, 'C' untuk center
    $pdf->Ln(15); // Tambahkan jarak setelah alamat

    // Tambahkan garis di bawah alamat
    $lineYPosition = $pdf->GetY(); // Posisi Y setelah alamat
    $pdf->Line(10, $lineYPosition, 200, $lineYPosition); // Garis dari kiri ke kanan pada posisi Y saat ini
    $pdf->Ln(5);
// Setel zona waktu ke Asia/Jakarta
date_default_timezone_set('Asia/Jakarta');

// Simpan waktu saat tombol ditekan
$currentTimestamp = date('Y-m-d H:i:s'); // Format MySQL
 // Tambahkan Tanggal Upload Dokumen di atas Laporan
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(70, 10, "Tanggal Upload Dokumen : " . date('d F Y H:i:s'), 0, 1, 'C'); // Format lengkap dengan waktu
$pdf->Ln(5); // Tambahkan jarak setelah tanggal


    // Judul laporan
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, "LAPORAN REKAPITULASI APPROVAL DOCUMENT", 0, 1, 'C');
    $pdf->Ln(10);

    // Tabel dan konten laporan tetap sama
    if ($result->num_rows > 0) {
        // Header tabel
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(10, 10, 'No', 1, 0, 'C'); // Kolom No
        $pdf->Cell(95, 10, 'Nama Document', 1, 0, 'C'); // Kolom Nama File
        $pdf->Cell(50, 10, 'Kategori Document', 1, 0, 'C'); // Kolom Kategori
        $pdf->Cell(40, 10, 'Tanggal Upload', 1, 0, 'C'); // Kolom Tanggal Upload
        $pdf->Ln();
    
        $index = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->SetFont('Arial', '', 10);

    // Variabel tinggi baris
    $cellWidth = 95;
    $cellHeight = 6;
    $documentName = utf8_decode($row['document_name']);

    // Hitung jumlah baris yang dibutuhkan oleh nama dokumen
    $textWidth = $pdf->GetStringWidth($documentName);
    $lineCount = ceil($textWidth / $cellWidth);
    $lineCount = max(1, $lineCount);
    $rowHeight = $lineCount * $cellHeight;

    // Posisi awal X dan Y
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Kolom No
    $pdf->SetXY($x, $y);
    $pdf->MultiCell(10, $rowHeight, $index++, 1, 'C');

    // Kolom Nama Document
    $pdf->SetXY($x + 10, $y);
    $pdf->MultiCell($cellWidth, $cellHeight, $documentName, 1, 'L');

    // Karena MultiCell memindahkan kursor ke bawah, kita harus reset Y manual
    // Kembali ke Y semula, tapi geser X ke kolom selanjutnya
    $pdf->SetXY($x + 10 + $cellWidth, $y);
    $pdf->MultiCell(50, $rowHeight, utf8_decode($row['nama_kategori']), 1, 'C');

    $pdf->SetXY($x + 10 + $cellWidth + 50, $y);
    $pdf->MultiCell(40, $rowHeight, $row['uploaded_at'], 1, 'C');

    // Set posisi ke Y bawah paling akhir
    $pdf->SetY($y + $rowHeight);
}


    } else {
        $pdf->Cell(0, 10, 'Tidak ada dokumen yang tersedia.', 1, 1, 'C');
    }

    // Tambahkan tempat tanda tangan
    $pdf->Ln(10); // Jarak setelah tabel
    $pdf->SetFont('Arial', '', 10); // Ukuran font kecil

    // Tanggal, bulan, tahun
    $pdf->Cell(120); // Geser ke kanan
    $pdf->Cell(0, 5, 'Bekasi, ' . date('d F Y'), 0, 1, 'C'); // Menampilkan tanggal secara otomatis

    // Posisi tanda tangan
    $pdf->Cell(120);
    $pdf->Cell(0, 5, 'Mengetahui,', 0, 1, 'C');
    $pdf->Cell(120);
    $pdf->Cell(0, 5, 'Kepala Bidang Kemitraan', 0, 1, 'C');
    $pdf->Ln(20); // Jarak untuk tanda tangan

    $pdf->Cell(120);
    $pdf->Cell(0, 5, '(Yoggi Herdani)', 0, 1, 'C');

    // Output PDF
    $pdf_file_name = 'Laporan_Semua_Kategori.pdf';
    $pdf->Output('I', $pdf_file_name);
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Kategori Dokumen</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<div class="header">
    <span>Reports Document</span>
    <div class="header-links">
    </div>
</div>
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
        <a href="statistik.php" class="active">
            <i class='bx bx-bar-chart-square'></i> Reports
        </a>
        <a href="manage_users.php" >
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
    <h1>Reports Dokumen</h1>

    <form method="POST" action="">
        <button type="submit" name="report_all" class="report-btn">Report Semua PDF</button>
    </form>
</div>
</body>
</html>

<style>
.report-btn {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 5px;
    font-size: 16px;
}
.report-btn:hover {
    background-color: #45a049;
}
</style>
