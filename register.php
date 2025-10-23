<?php
session_start();
require 'helpers.php';

// Jika sudah login, redirect ke beranda
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if(!$nama || !$nik || !$username || !$password){
        $error = '❌ Semua field harus diisi!';
    } elseif(strlen($nik) < 16){
        $error = '❌ NIK harus 16 digit!';
    } elseif(strlen($password) < 6){
        $error = '❌ Password minimal 6 karakter!';
    } else {
        $users = read_users();
        $username_exists = false;
        
        foreach($users as $u){ 
            if($u['username'] === $username){ 
                $username_exists = true;
                break;
            } 
        }
        
        if($username_exists){
            $error = '❌ Username sudah terdaftar!';
        } else {
            // Hash password sebelum disimpan
            $users[] = [
                'nama' => $nama,
                'nik' => $nik,
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            write_users($users);
            
            // Auto login setelah registrasi
            $_SESSION['user'] = [
                'nama' => $nama,
                'nik' => $nik,
                'username' => $username
            ];
            
            header('Location: index.php'); 
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | RentCamp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav_simple.php'; ?>

<div class="login-container">
    <div class="login-box register-box">
        <h2>🏕️ Daftar Akun Baru</h2>
        
        <?php if($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap" required value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>">
            
            <label>NIK (16 digit)</label>
            <input type="text" name="nik" placeholder="Masukkan NIK 16 digit" required maxlength="16" pattern="[0-9]{16}" value="<?php echo htmlspecialchars($_POST['nik'] ?? ''); ?>">
            
            <label>Username</label>
            <input type="text" name="username" placeholder="Pilih username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
            
            <button class="btn" type="submit">Daftar & Login</button>
        </form>
        
        <div class="daftar-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>