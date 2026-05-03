<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Kuis - Quiz Pro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <?php if ($soal) { ?>
            <!-- Bagian Skor -->
            <div class="card text-center" style="margin-bottom: 20px;">
                <h3>Kuis Selesai!</h3>
                <h1 class="<?= $is_correct ? 'text-success' : 'text-danger' ?>" style="font-size: 48px; margin: 10px 0;">
                    <?= $skor ?>%
                </h1>
                <p><?= $pesan ?></p>
                <div class="action-buttons" style="justify-content: center; gap: 15px; margin-top: 20px;">
                    <a href="kuis.php"><button class="btn-primary">Kuis Baru</button></a>
                </div>
            </div>

            <!-- Bagian Review Jawaban -->
            <h3>Review Jawaban</h3>
            <div class="card quiz-card <?= $is_correct ? 'border-success' : 'border-danger' ?>">
                <p class="pertanyaan"><strong>Soal:</strong> <?= htmlspecialchars($soal['pertanyaan']) ?></p>

                <div style="margin-top: 15px;">
                    <p>
                        Jawaban Anda:
                        <span class="badge <?= $is_correct ? 'bg-success' : 'bg-danger' ?>">
                            <!-- Menampilkan isi opsi yang dipilih user -->
                            <?= htmlspecialchars($soal['opsi_' . strtolower($jawaban_user ?? '')]) ?>
                        </span>
                    </p>

                    <?php if (!$is_correct) { ?>
                        <p style="margin-top: 10px;">
                            Jawaban Benar:
                            <span class="badge bg-success">
                                <?= htmlspecialchars($soal['opsi_' . strtolower($soal['jawaban_benar'])]) ?>
                            </span>
                        </p>
                    <?php } ?>
                </div>

                <!-- Menampilkan Penjelasan jika ada -->
                <?php if (!empty($soal['penjelasan'])) { ?>
                    <div class="penjelasan-box">
                        <p><strong>💡 Penjelasan:</strong></p>
                        <p><?= nl2br(htmlspecialchars($soal['penjelasan'])) ?></p>
                    </div>
                <?php } ?>
                <?php if (!empty($soal['penjelasan'])) { ?>
                    <div class="penjelasan-box">
                        <p><strong>💡 Penjelasan:</strong></p>
                        <p><?= nl2br(htmlspecialchars($soal['penjelasan'])) ?></p>
                    </div>
                <?php } ?>

                <!-- Baris Baru: Menampilkan Waktu Tempuh -->
                <p style="margin-top: 15px; font-size: 12px; color: #a0a0b8;">Waktu pengerjaan:
                    <?= htmlspecialchars($waktu_tempuh) ?>s</p>
            </div>
        <?php } else { ?>
            <div class="card">
                <p class="text-center">Tidak ada data kuis yang diproses. <br><br> <a href='kuis.php'><button
                            class="btn-primary">Kembali ke kuis</button></a></p>
            </div>
        <?php } ?>
    </div>
</body>

</html>