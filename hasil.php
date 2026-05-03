<?php
// --- BAGIAN LOGIKA (CONTROLLER) ---
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$soal = null;
$skor = 0;
$is_correct = false;
$pesan = "";

// Pastikan ada data yang dikirim dari form kuis
if(isset($_POST['id_soal']) && isset($_POST['jawaban'])) {
    $id_soal = $_POST['id_soal'];
    $jawaban_user = $_POST['jawaban'];
    $waktu_tempuh = isset($_POST['waktu_tempuh']) ? $_POST['waktu_tempuh'] : 0; 

    // Ambil data soal dari database
    $query = mysqli_query($conn, "SELECT * FROM soal_pengetahuan WHERE id = '$id_soal'");
    $soal = mysqli_fetch_assoc($query);

    if($soal) {
        $jawaban_benar = $soal['jawaban_benar'];
        
        // Cek jawaban
        $is_correct = ($jawaban_user == $jawaban_benar);
        $skor = $is_correct ? 100 : 0;
        $pesan = $is_correct ? "Luar Biasa! 🎉" : "Tetap Semangat! 💪";
    }
}

// --- MEMANGGIL TAMPILAN (VIEW) ---
include 'tampilan_hasil.php';
?>