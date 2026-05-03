<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin - Panel Quiz Pro</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan CSS khusus tabel riwayat */
        .table-riwayat {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            color: #a0a0b8;
        }

        .table-riwayat th,
        .table-riwayat td {
            padding: 12px;
            border-bottom: 1px solid #3a3a5c;
            text-align: left;
        }

        .table-riwayat th {
            color: #ffffff;
            background-color: #262640;
        }

        .table-riwayat tr:hover {
            background-color: #2d2d4a;
        }
    </style>
</head>

<body>
    <div class="container" style="max-width: 900px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Panel Admin Quiz Pro</h2>
            <div>
                <a href="kuis.php" target="_blank"><button class="btn-primary"
                        style="background-color: #3b82f6; margin-right: 10px;">Coba Kuis</button></a>
                <a href="logout.php"><button class="btn-secondary">Keluar</button></a>
            </div>
        </div>

        <?= $pesan_notifikasi ?>

        <!-- BAGIAN FORM TAMBAH SOAL -->
        <div class="card">
            <h3 style="margin-bottom: 15px; color: #9333ea;">Buat Soal Baru</h3>
            <form method="POST" action="admin.php">

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Kategori:</label>
                        <input type="text" name="kategori" required placeholder="Contoh: Pengetahuan Indonesia">
                    </div>
                    <div style="flex: 1;">
                        <label>Tingkat Kesulitan:</label>
                        <select name="tingkat_kesulitan" required>
                            <option value="Mudah">Mudah</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Sulit">Sulit</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label>Mode Pembelajaran:</label>
                        <select name="mode_pembelajaran" required>
                            <option value="Latihan">Latihan</option>
                            <option value="Timed Quiz">Timed Quiz</option>
                            <option value="Mode Belajar">Mode Belajar</option>
                        </select>
                    </div>
                    <div style="margin-top: 15px; margin-bottom: 15px;">
                        <label>Waktu Pengerjaan (Detik): <span style="color: #a0a0b8; font-size: 12px;">*Wajib diisi
                                angka untuk Timed Quiz (misal: 30), isi 0 untuk Latihan/Belajar.</span></label>
                        <input type="number" name="waktu_detik" value="0" required>
                    </div>
                </div>

                <label>Pertanyaan:</label>
                <textarea name="pertanyaan" rows="3" required
                    placeholder="Tuliskan pertanyaan kuis di sini..."></textarea>

                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;"><label>Opsi A:</label> <input type="text" name="opsi_a" required></div>
                    <div style="flex: 1;"><label>Opsi B:</label> <input type="text" name="opsi_b" required></div>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;"><label>Opsi C:</label> <input type="text" name="opsi_c" required></div>
                    <div style="flex: 1;"><label>Opsi D:</label> <input type="text" name="opsi_d" required></div>
                </div>

                <label>Jawaban Benar:</label>
                <select name="jawaban_benar">
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>

                <label>Penjelasan (Opsional):</label>
                <textarea name="penjelasan" rows="2"
                    placeholder="Penjelasan untuk ditampilkan saat review jawaban..."></textarea>

                <button type="submit" name="simpan" class="btn-primary" style="margin-top: 15px; width: 100%;">Simpan
                    Soal</button>
            </form>
        </div>

        <!-- BAGIAN RIWAYAT SOAL -->
      <!-- BAGIAN RIWAYAT SOAL -->
        <h3 style="margin-top: 40px; margin-bottom: 15px;">Riwayat Soal Dibuat</h3>
        <div class="card" style="padding: 15px; overflow-x: auto;">
            <table class="table-riwayat">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kategori</th>
                        <th>Kesulitan</th>
                        <th>Mode</th>
                        <th>Pertanyaan</th>
                        <th style="text-align: center;">Aksi</th> <!-- Kolom Baru -->
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query_riwayat)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td>
                            <span class="badge" style="background-color: <?= $row['tingkat_kesulitan'] == 'Mudah' ? '#10b981' : ($row['tingkat_kesulitan'] == 'Sedang' ? '#f59e0b' : '#ef4444') ?>;">
                                <?= $row['tingkat_kesulitan'] ?>
                            </span>
                        </td>
                        <td><?= $row['mode_pembelajaran'] ?></td>
                        <td><?= substr(htmlspecialchars($row['pertanyaan']), 0, 40) ?>...</td>
                        <td style="text-align: center;">
                            <!-- Tombol Edit dan Hapus -->
                            <a href="edit_soal.php?id=<?= $row['id'] ?>" class="btn-secondary" style="padding: 5px 10px; font-size: 12px; margin-right: 5px; color: #3b82f6; border-color: #3b82f6; text-decoration: none;">Edit</a>
                            <a href="hapus_soal.php?id=<?= $row['id'] ?>" class="btn-secondary" style="padding: 5px 10px; font-size: 12px; color: #ef4444; border-color: #ef4444; text-decoration: none;" onclick="return confirm('Yakin ingin menghapus soal ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>