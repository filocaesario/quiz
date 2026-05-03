<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung arahkan ke halaman yang sesuai
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
        exit();
    } else {
        header("Location: kuis.php");
        exit();
    }
}

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek kecocokan data di database
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan sesi
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Arahkan berdasarkan role
        if ($data['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: kuis.php");
        }
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Quiz Pro</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan sedikit CSS khusus halaman login */
        .login-container { max-width: 400px; margin: 100px auto; }
        input[type="password"] {
            width: 100%; padding: 12px; background-color: #12121e;
            border: 1px solid #3a3a5c; border-radius: 8px; color: white; margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="card">
            <h2 class="text-center" style="color: #9333ea;">Masuk ke Quiz Pro</h2>
            
            <?php if($error != '') { ?>
                <div class="badge bg-danger text-center" style="margin-bottom: 15px; padding: 10px;"><?= $error ?></div>
            <?php } ?>

            <form action="" method="POST">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username...">

                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password...">

                <button type="submit" name="login" class="btn-primary" style="width: 100%;">Login</button>
            </form>
        </div>
    </div>
</body>
</html>