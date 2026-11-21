<?php
session_start();
include 'koneksi.php';

$error = '';
// Ambil data cookie jika sebelumnya pernah login
$last_user = isset($_COOKIE['adha_last_user']) ? $_COOKIE['adha_last_user'] : '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query  = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Simpan Cookie username selama 7 hari (syarat Cookies tugas)
            setcookie('adha_last_user', $user['username'], time() + (86400 * 7), "/");

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Adha Store App</title>
    <style>
        body { background: #0d1117; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #161b22; padding: 30px; border-radius: 12px; border: 1px solid #30363d; width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #30363d; background: #0d1117; color: #fff; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #00f2fe; border: none; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .error { color: #ff7b72; font-size: 14px; margin-bottom: 10px; }
        .cookie-info { font-size: 12px; color: #94a3b8; background: #0d1117; padding: 6px 10px; border-radius: 6px; border: 1px dashed #30363d; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Adha Store App</h2>
        <?php if($last_user): ?>
            <div class="cookie-info">🍪 Terakhir login: <b><?= htmlspecialchars($last_user); ?></b></div>
        <?php endif; ?>
        <?php if($error): ?><p class="error"><?= $error; ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($last_user); ?>" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>
        <p style="text-align: center; margin-top: 16px; font-size: 13px; color: #94a3b8;">
            Belum punya akun? <a href="register.php" style="color: #00f2fe; text-decoration: none; font-weight: bold;">Daftar di sini</a>
        </p>
    </div>
</body>
</html>