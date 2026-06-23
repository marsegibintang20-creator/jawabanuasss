<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if ($password === $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role']; 

            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username atau Password salah!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - E-Perpus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
        body { background: linear-gradient(135deg, #667eea, #764ba2); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .box { background:white; padding:40px; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,0.3); width:400px; max-width:90%; }
        .box h2 { text-align:center; color:#2d3748; margin-bottom:5px; }
        .box h2 i { color:#667eea; }
        .box p { text-align:center; color:#718096; margin-bottom:30px; font-size:14px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; font-weight:600; color:#4a5568; margin-bottom:5px; font-size:14px; }
        .form-group input { width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; font-size:14px; }
        .form-group input:focus { outline:none; border-color:#667eea; }
        .btn { width:100%; padding:14px; background:linear-gradient(135deg,#667eea,#764ba2); color:white; border:none; border-radius:10px; font-size:16px; font-weight:600; cursor:pointer; }
        .btn:hover { transform:scale(1.02); }
        .link { text-align:center; margin-top:20px; font-size:14px; color:#718096; }
        .link a { color:#667eea; text-decoration:none; font-weight:600; }
        .alert { background:#fed7d7; color:#742a2a; padding:12px; border-radius:10px; margin-bottom:20px; border-left:4px solid #e53e3e; }
    </style>
</head>
<body>
    <div class="box">
        <h2><i class="fas fa-book"></i> E-Perpus</h2>
        <p>Silakan login untuk melanjutkan</p>
        <?php if (isset($error)): ?>
            <div class="alert"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn"><i class="fas fa-sign-in-alt"></i> Masuk</button>
        </form>
        <div class="link">Belum punya akun? <a href="register.php">Daftar di sini</a></div>
    </div>
</body>
</html>