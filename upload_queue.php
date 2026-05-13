    <?php
    require 'vendor/autoload.php';
    use setasign\Fpdi\Fpdi;

    function getPageCount($path) {
        try {
            $pdf = new Fpdi();
            return $pdf->setSourceFile($path);
        } catch (Exception $e) {
            return 1;
        }
    }

    session_start();
    include('db.php');

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    if (isset($_GET['stamp']) && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $pages = isset($_GET['page']) ? array_map('intval', $_GET['page']) : [];
        $width = 50;
        $height = 50;
        $position = $_GET['position'] ?? 'bottom-left';

        if (empty($pages)) {
            header("Location: reports.php?error=Silakan pilih halaman untuk menambahkan stempel.");
            exit();
        }

        $stmt = $conn->prepare("SELECT * FROM upload_queue WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            $kategori_id = $row['kategori_id'];
            $document_path = $row['document_path'];
            $document_name = pathinfo($row['document_name'], PATHINFO_FILENAME);
            $document_extension = pathinfo($row['document_name'], PATHINFO_EXTENSION);
            $output_path = 'uploads/' . $document_name . '_stamped.' . $document_extension;
            $stamp_path = 'images/stempel.png';

            if (!file_exists($document_path)) {
                header("Location: reports.php?error=File PDF tidak ditemukan.");
                exit();
            }

            if (!file_exists($stamp_path)) {
                header("Location: reports.php?error=Gambar stempel tidak ditemukan.");
                exit();
            }

            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $pdf = new Fpdi();
            try {
                $pageCount = $pdf->setSourceFile($document_path);
            } catch (Exception $e) {
                header("Location: reports.php?error=Gagal membaca file PDF.");
                exit();
            }

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $tplIdx = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($tplIdx);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tplIdx, 0, 0, $size['width'], $size['height']);

                switch ($position) {
                    case 'bottom-left':
                        $x = 10; $y = $size['height'] - $height - 10; break;
                    case 'bottom-right':
                        $x = $size['width'] - $width - 10; $y = $size['height'] - $height - 10; break;
                    case 'top-left':
                        $x = 10; $y = 10; break;
                    case 'top-right':
                        $x = $size['width'] - $width - 10; $y = 10; break;
                    case 'center':
                        $x = ($size['width'] - $width) / 2; $y = ($size['height'] - $height) / 2; break;
                    default:
                        $x = 150; $y = 220; break;
                }

                if (in_array($pageNo, $pages)) {
                    try {
                        $pdf->Image($stamp_path, $x, $y, $width, $height, 'PNG');
                    } catch (Exception $e) {
                        header("Location: reports.php?error=Gagal menambahkan stempel ke halaman $pageNo.");
                        exit();
                    }
                }
            }

            $pdf->Output('F', $output_path);

            if (file_exists($output_path)) {
                $stmt = $conn->prepare("INSERT INTO documents (user_id, document_name, document_path, kategori_id) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("issi", $row['user_id'], $row['document_name'], $output_path, $kategori_id);

                if ($stmt->execute()) {
                    $stmt = $conn->prepare("DELETE FROM upload_queue WHERE id = ? AND user_id = ?");
                    $stmt->bind_param("ii", $id, $_SESSION['user_id']);
                    if ($stmt->execute()) {
                        header("Location: stamped_result.php?file=" . rawurlencode(basename($output_path)));
                        exit();
                    } else {
                        header("Location: reports.php?error=Gagal menghapus dari upload queue.");
                        exit();
                    }
                } else {
                    header("Location: reports.php?error=Gagal menyimpan ke tabel documents.");
                    exit();
                }
            } else {
                header("Location: reports.php?error=Gagal membuat file PDF yang di-stempel.");
                exit();
            }
        }
    }

    // PROSES DELETE
    if (isset($_GET['delete']) && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM upload_queue WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            $document_path = $row['document_path'];
            if (file_exists($document_path)) {
                unlink($document_path);
            }

            $stmt = $conn->prepare("DELETE FROM upload_queue WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $_SESSION['user_id']);
            if ($stmt->execute()) {
                header("Location: upload_queue.php");
                exit();
            } else {
                echo "Gagal menghapus dokumen dari upload queue.";
            }
        } else {
            echo "Dokumen tidak ditemukan.";
        }
    }

    // TAMPILKAN ANTRIAN
    $stmt = $conn->prepare("SELECT * FROM upload_queue WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Queue</title>
    <link rel="stylesheet" href="upload document3.css">
</head>
<body>
    <style>/* ─── Tambahan kecil untuk tombol kembali ─── */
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
        .back-btn:hover{opacity:.7;}</style>
<div class="header">
<a href="documents.php" class="back-btn" title="Kembali ke daftar dokumen">&#8592;</a>
    Stamped Document
</div>
<div class="content">
    <div class="table-container">
        <table>
            <?php if ($result->num_rows === 0): ?>
                <tr><td colspan="2">Tidak ada dokumen dalam antrian.</td></tr>
            <?php endif; ?>

            <?php while ($row = $result->fetch_assoc()): 
                $pageCount = file_exists($row['document_path']) ? getPageCount($row['document_path']) : 1;
            ?>
            <tr>
                <td><?= htmlspecialchars($row['document_name']); ?></td>
                <td>
                    <form method="GET" action="upload_queue.php" class="stamp-form" id="form-<?= $row['id']; ?>">
                        <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                        <label>Select Pages:</label>
                        <select name="page[]" multiple>
                            <?php for ($i = 1; $i <= $pageCount; $i++): ?>
                                <option value="<?= $i; ?>">Page <?= $i; ?></option>
                            <?php endfor; ?>
                        </select><button type="submit" name="stamp" value="1" class="stamp-button" data-form-id="<?= $row['id']; ?>">Stamp</button>
                        <form method="GET" action="upload_queue.php" style="display:inline;">
                            <input type="hidden" name="delete" value="1">
                            <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                            <button type="submit" class="stamp-button" onclick="return confirm('Yakin hapus dokumen ini?')">Delete</button>
                        </form>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<!-- Validasi hanya untuk tombol Stamp -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stampButtons = document.querySelectorAll('.stamp-button');

    stampButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const formId = this.getAttribute('data-form-id');
            const form = document.getElementById('form-' + formId);
            const select = form.querySelector('select[name="page[]"]');
            const selected = Array.from(select.options).filter(option => option.selected);

            if (selected.length === 0) {
                alert('Silakan pilih setidaknya satu halaman untuk di-stempel.');
                e.preventDefault();
            }
        });
    });
});
</script>
</body>
</html>

