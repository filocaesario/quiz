<?php
session_start();
session_destroy(); // Menghapus semua sesi
header("Location: login.php"); // Kembali ke halaman login
exit();
?>