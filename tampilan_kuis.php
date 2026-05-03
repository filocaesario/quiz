<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Quiz Pro - <?= htmlspecialchars($soal['mode_pembelajaran'] ?? '') ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="max-width: 700px;"> <!-- Dipersempit agar mirip desain -->
        <?php if ($soal) {
            $mode = $soal['mode_pembelajaran'];
            ?>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="color: #cbd5e1; margin: 0; font-weight: normal;">Mode: <span
                        style="font-weight: bold; color: #f8fafc;"><?= $mode ?></span></h4>
                <span class="badge"
                    style="background-color: #334155; color: #f8fafc; font-size: 12px;"><?= htmlspecialchars($soal['tingkat_kesulitan']) ?></span>
            </div>

            <!-- Progress Bar Visual untuk Timed Quiz -->
            <?php if ($mode == 'Timed Quiz') { ?>
                <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                    <span style="color: #ef4444; font-weight: bold;">⚠️ Sisa Waktu</span>
                    <span id="timer_teks" style="color: #ef4444; font-weight: bold;"><?= $soal['waktu_detik'] ?>s</span>
                </div>
                <div class="progress-container">
                    <div id="waktu_bar" class="progress-bar"></div>
                </div>
            <?php } else { ?>
                <!-- Garis pembatas elegan jika bukan timed quiz -->
                <hr style="border: 0; height: 1px; background-color: #334155; margin-bottom: 25px;">
            <?php } ?>

            <!-- Kotak Kuis Utama -->
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 22px; font-weight: 600; line-height: 1.5; color: #f8fafc; margin-bottom: 30px;">
                    <?= htmlspecialchars($soal['pertanyaan']) ?>
                </h2>

                <form id="form_kuis" action="hasil.php" method="POST">
                    <input type="hidden" name="id_soal" value="<?= $soal['id'] ?>">
                    <input type="hidden" name="waktu_tempuh" id="waktu_tempuh" value="0">

                    <div style="display: flex; flex-direction: column; gap: 12px;"> <!-- Gap mengatur jarak antar radio -->
                        <label class="opsi-label"><input type="radio" name="jawaban" value="A" required>
                            <div class="opsi-box"><?= htmlspecialchars($soal['opsi_a']) ?></div>
                        </label>
                        <label class="opsi-label"><input type="radio" name="jawaban" value="B">
                            <div class="opsi-box"><?= htmlspecialchars($soal['opsi_b']) ?></div>
                        </label>
                        <label class="opsi-label"><input type="radio" name="jawaban" value="C">
                            <div class="opsi-box"><?= htmlspecialchars($soal['opsi_c']) ?></div>
                        </label>
                        <label class="opsi-label"><input type="radio" name="jawaban" value="D">
                            <div class="opsi-box"><?= htmlspecialchars($soal['opsi_d']) ?></div>
                        </label>
                    </div>

                    <!-- Tombol Belajar (Khusus Mode Belajar) -->
                    <?php if ($mode == 'Mode Belajar') { ?>
                        <div style="margin-top: 25px;">
                            <button type="button" class="btn-secondary"
                                style="width: 100%; border: 2px solid #9333ea; color: #c084fc; background-color: rgba(147,51,234,0.05);"
                                onclick="tampilkanJawaban()">
                                <span style="margin-right: 8px;">💡</span> Lihat Jawaban & Penjelasan
                            </button>
                        </div>

                        <div id="box_belajar"
                            style="display: none; margin-top: 15px; padding: 20px; background-color: rgba(147, 51, 234, 0.1); border-radius: 12px; border-left: 5px solid #9333ea; color: #cbd5e1; line-height: 1.6;">
                            <p style="margin-bottom: 12px; color: #f8fafc;">Jawaban Benar: <strong
                                    style="color: #10b981;"><?= $soal['jawaban_benar'] ?></strong></p>
                            <p><?= nl2br(htmlspecialchars($soal['penjelasan'])) ?></p>
                        </div>
                    <?php } ?>

                    <!-- Tombol Navigasi Bawah -->
                    <div
                        style="display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 1px solid #334155;">
                        <a href="logout.php"
                            style="text-decoration: none; color: #94a3b8; padding: 12px 20px; border-radius: 8px; border: 1px solid #334155; font-weight: 500;">&larr;
                            Keluar</a>
                        <button type="submit" class="btn-primary" style="padding: 12px 30px;">Selanjutnya &rarr;</button>
                    </div>
                </form>
            </div>

            <!-- SCRIPT WAKTU (Sama seperti sebelumnya, dengan tambahan animasi bar) -->
            <script>
                let mode = "<?= $mode ?>";
                let waktuTempuh = 0;

                if (mode === 'Latihan') {
                    setInterval(() => {
                        waktuTempuh++;
                        document.getElementById('waktu_tempuh').value = waktuTempuh;
                    }, 1000);
                }

                if (mode === 'Timed Quiz') {
                    let totalWaktu = parseInt("<?= $soal['waktu_detik'] ?>");
                    let waktuSisa = totalWaktu;

                    let hitungMundur = setInterval(() => {
                        waktuSisa--;
                        waktuTempuh++;
                        document.getElementById('waktu_tempuh').value = waktuTempuh;

                        // Update teks dan animasi bar
                        document.getElementById('timer_teks').innerText = waktuSisa + "s";
                        let persentaseWaktu = (waktuSisa / totalWaktu) * 100;
                        document.getElementById('waktu_bar').style.width = persentaseWaktu + "%";

                        if (waktuSisa <= 0) {
                            clearInterval(hitungMundur);
                            document.getElementById('form_kuis').submit(); // Otomatis submit tanpa alert mengganggu
                        }
                    }, 1000);
                }

                function tampilkanJawaban() {
                    document.getElementById('box_belajar').style.display = 'block';
                }
            </script>
        <?php } ?>
    </div>
</body>

</html>