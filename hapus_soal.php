<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM soal_pengetahuan WHERE id = '$id'");
    
    if($hapus) {
        // Jika berhasil, kembali ke admin.php dengan pesan sukses (opsional)
        echo "<script>alert('Soal berhasil dihapus!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus soal.'); window.location='admin.php';</script>";
    }
} else {
    header("Location: admin.php");
}
?>