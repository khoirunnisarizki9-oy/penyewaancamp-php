<?php
session_start();
require 'helpers.php';

// Jika sudah login, langsung ke beranda
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = '';

// Cek form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(!$username || !$password){
        $error = '❌ Username dan password harus diisi!';
    } else {
        $users = read_users();
        $login_success = false;

        // Loop data user
        foreach ($users as $user) {
            if (isset($user['username']) && $user['username'] === $username) {
                // Verifikasi password dengan password_verify
                if(isset($user['password']) && password_verify($password, $user['password'])){
                    // Simpan sesi login
                    $_SESSION['user'] = [
                        'username' => $user['username'],
                        'nama' => $user['nama'] ?? $user['username'],
                        'nik' => $user['nik'] ?? ''
                    ];
                    $login_success = true;
                    break;
                }
            }
        }

        if ($login_success) {
            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RentCamp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav_simple.php'; ?>

<div class="login-container">
    <div class="login-box">
        <h2>🏕️ Login Penyewa</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="daftar-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>