<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';

// Menangkap ID soal dari URL
$id = $_GET['id'] ?? '';
if(empty($id)) {
    header("Location: admin.php");
    exit();
}

// Ambil data soal dari database
$query_ambil = mysqli_query($conn, "SELECT * FROM soal_pengetahuan WHERE id = '$id'");
$soal = mysqli_fetch_assoc($query_ambil);

if(!$soal) {
    echo "Soal tidak ditemukan!";
    exit();
}

$pesan_notifikasi = "";

// Proses Update Jika Form Disubmit
if(isset($_POST['update'])) {
    $kategori = $_POST['kategori'];
    $tingkat_kesulitan = $_POST['tingkat_kesulitan'];
    $mode_pembelajaran = $_POST['mode_pembelajaran'];
    $waktu_detik = $_POST['waktu_detik'];
    $pertanyaan = $_POST['pertanyaan'];
    $a = $_POST['opsi_a'];
    $b = $_POST['opsi_b'];
    $c = $_POST['opsi_c'];
    $d = $_POST['opsi_d'];
    $benar = $_POST['jawaban_benar'];
    $penjelasan = $_POST['penjelasan'];

    $query_update = "UPDATE soal_pengetahuan SET 
                     kategori='$kategori', tingkat_kesulitan='$tingkat_kesulitan', mode_pembelajaran='$mode_pembelajaran',
                     waktu_detik='$waktu_detik', pertanyaan='$pertanyaan', opsi_a='$a', opsi_b='$b', opsi_c='$c', 
                     opsi_d='$d', jawaban_benar='$benar', penjelasan='$penjelasan' 
                     WHERE id='$id'";
    
    if(mysqli_query($conn, $query_update)) {
        echo "<script>alert('Soal berhasil diperbarui!'); window.location='admin.php';</script>";
        exit();
    } else {
        $pesan_notifikasi = "<p class='badge bg-danger'>Gagal memperbarui: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Soal - Panel Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 900px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Edit Soal ID: <?= $soal['id'] ?></h2>
            <a href="admin.php"><button class="btn-secondary">&larr; Batal & Kembali</button></a>
        </div>
        
        <?= $pesan_notifikasi ?>

        <div class="card">
            <form method="POST" action="">
                <!-- Form input disi dengan data lama ($soal['nama_kolom']) -->
                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Kategori:</label>
                        <input type="text" name="kategori" value="<?= htmlspecialchars($soal['kategori']) ?>" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Tingkat Kesulitan:</label>
                        <select name="tingkat_kesulitan" required>
                            <option value="Mudah" <?= $soal['tingkat_kesulitan'] == 'Mudah' ? 'selected' : '' ?>>Mudah</option>
                            <option value="Sedang" <?= $soal['tingkat_kesulitan'] == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                            <option value="Sulit" <?= $soal['tingkat_kesulitan'] == 'Sulit' ? 'selected' : '' ?>>Sulit</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label>Mode Pembelajaran:</label>
                        <select name="mode_pembelajaran" required>
                            <option value="Latihan" <?= $soal['mode_pembelajaran'] == 'Latihan' ? 'selected' : '' ?>>Latihan</option>
                            <option value="Timed Quiz" <?= $soal['mode_pembelajaran'] == 'Timed Quiz' ? 'selected' : '' ?>>Timed Quiz</option>
                            <option value="Mode Belajar" <?= $soal['mode_pembelajaran'] == 'Mode Belajar' ? 'selected' : '' ?>>Mode Belajar</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Waktu Pengerjaan (Detik):</label>
                    <input type="number" name="waktu_detik" value="<?= $soal['waktu_detik'] ?>" required>
                </div>

                <label>Pertanyaan:</label>
                <textarea name="pertanyaan" rows="3" required><?= htmlspecialchars($soal['pertanyaan']) ?></textarea>

                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;"><label>Opsi A:</label> <input type="text" name="opsi_a" value="<?= htmlspecialchars($soal['opsi_a']) ?>" required></div>
                    <div style="flex: 1;"><label>Opsi B:</label> <input type="text" name="opsi_b" value="<?= htmlspecialchars($soal['opsi_b']) ?>" required></div>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;"><label>Opsi C:</label> <input type="text" name="opsi_c" value="<?= htmlspecialchars($soal['opsi_c']) ?>" required></div>
                    <div style="flex: 1;"><label>Opsi D:</label> <input type="text" name="opsi_d" value="<?= htmlspecialchars($soal['opsi_d']) ?>" required></div>
                </div>

                <label>Jawaban Benar:</label>
                <select name="jawaban_benar">
                    <option value="A" <?= $soal['jawaban_benar'] == 'A' ? 'selected' : '' ?>>A</option>
                    <option value="B" <?= $soal['jawaban_benar'] == 'B' ? 'selected' : '' ?>>B</option>
                    <option value="C" <?= $soal['jawaban_benar'] == 'C' ? 'selected' : '' ?>>C</option>
                    <option value="D" <?= $soal['jawaban_benar'] == 'D' ? 'selected' : '' ?>>D</option>
                </select>

                <label>Penjelasan (Opsional):</label>
                <textarea name="penjelasan" rows="2"><?= htmlspecialchars($soal['penjelasan']) ?></textarea>

                <button type="submit" name="update" class="btn-primary" style="margin-top: 15px; width: 100%; background-color: #3b82f6;">Update Soal</button>
            </form>
        </div>
    </div>
</body>
</html>