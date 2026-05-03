<?php
// --- BAGIAN LOGIKA (CONTROLLER) ---

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Mengambil 1 soal secara acak dari database
$query = mysqli_query($conn, "SELECT * FROM soal_pengetahuan ORDER BY RAND() LIMIT 1");
$soal = mysqli_fetch_assoc($query);

// --- MEMANGGIL TAMPILAN (VIEW) ---
// Setelah logika selesai mengeksekusi data (menyimpan variabel $soal), 
// kita "tempelkan" file HTML-nya di bawah sini.
include 'tampilan_kuis.php';
?>