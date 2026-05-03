<?php
// --- BAGIAN LOGIKA (CONTROLLER) ---
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';

$pesan_notifikasi = "";

// 1. Proses jika tombol simpan ditekan
if(isset($_POST['simpan'])) {
    $kategori = $_POST['kategori'];
    $tingkat_kesulitan = $_POST['tingkat_kesulitan']; // Fitur Baru
    $mode_pembelajaran = $_POST['mode_pembelajaran']; // Fitur Baru
    $waktu_detik = $_POST['waktu_detik'];
    $pertanyaan = $_POST['pertanyaan'];
    $a = $_POST['opsi_a'];
    $b = $_POST['opsi_b'];
    $c = $_POST['opsi_c'];
    $d = $_POST['opsi_d'];
    $benar = $_POST['jawaban_benar'];
    $penjelasan = $_POST['penjelasan'];

    $query = "INSERT INTO soal_pengetahuan (kategori, tingkat_kesulitan, mode_pembelajaran, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar, penjelasan) 
              VALUES ('$kategori', '$tingkat_kesulitan', '$mode_pembelajaran', '$pertanyaan', '$a', '$b', '$c', '$d', '$benar', '$penjelasan')";
    
    if(mysqli_query($conn, $query)) {
        $pesan_notifikasi = "<p class='badge bg-success' style='display:block; padding:15px; margin-bottom:20px;'>Soal berhasil ditambahkan!</p>";
    } else {
        $pesan_notifikasi = "<p class='badge bg-danger' style='display:block; padding:15px; margin-bottom:20px;'>Gagal menyimpan soal: " . mysqli_error($conn) . "</p>";
    }
}

// 2. Mengambil data untuk Riwayat Soal (Diurutkan dari yang terbaru / ID terbesar)
$query_riwayat = mysqli_query($conn, "SELECT * FROM soal_pengetahuan ORDER BY id DESC");

// --- MEMANGGIL TAMPILAN (VIEW) ---
include 'tampilan_admin.php';
?>