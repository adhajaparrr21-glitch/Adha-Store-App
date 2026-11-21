<?php
session_start();
include 'koneksi.php';

$pesan = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Enkripsi password biar aman
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password_hashed')";
    
    if (mysqli_query($conn, $query)) {
        $pesan = "Registrasi berhasil! Silakan <a href='login.php' style='color:#00f2fe;'>Login di sini</a>.";
    } else {
        $pesan = "Gagal mendaftar: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Adha Store App</title>
    <style>
        body { background: #0d1117; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #161b22; padding: 30px; border-radius: 12px; border: 1px solid #30363d; width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #30363d; background: #0d1117; color: #fff; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #00f2fe; border: none; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .pesan { color: #58a6ff; font-size: 14px; margin-bottom: 10px; }
        a { color: #8b949e; text-decoration: none; font-size: 14px; display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Akun</h2>
        <?php if($pesan): ?><p class="pesan"><?= $pesan; ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Daftar Sekarang</button>
        </form>
        <a href="login.php">Sudah punya akun? Login</a>
    </div>
</body>
</html>