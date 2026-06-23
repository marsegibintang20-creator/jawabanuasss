<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    $errors = [];
    if (strlen($username) < 3) $errors[] = "Username minimal 3 karakter!";
    if (strlen($nama_lengkap) < 3) $errors[] = "Nama lengkap minimal 3 karakter!";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid!";
    if (strlen($password) < 6) $errors[] = "Password minimal 6 karakter!";
    if ($password !== $confirm) $errors[] = "Konfirmasi password tidak cocok!";
    
    $cek = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) $errors[] = "Username sudah terdaftar!";
    
    if (empty($errors)) {
        $query = "INSERT INTO users (username, password, nama_lengkap, email, role) 
                  VALUES ('$username', '$password', '$nama_lengkap', '$email', 'anggota')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Registrasi Berhasil!'); window.location='login.php';</script>";
        }
    } else {
        $msg = implode("\\n", $errors);
        echo "<script>alert('❌ $msg');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar - E-Perpus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
        body { background: linear-gradient(135deg, #667eea, #764ba2); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .box { background:white; padding:35px; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,0.3); width:400px; max-width:90%; }
        .box h3 { text-align:center; color:#2d3748; }
        .box .sub { text-align:center; color:#718096; font-size:14px; margin-bottom:25px; }
        .form-group { margin-bottom:15px; }
        .form-group label { display:block; font-weight:600; color:#4a5568; font-size:14px; margin-bottom:5px; }
        .form-group input { width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; font-size:14px; }
        .form-group input:focus { outline:none; border-color:#667eea; }
        .btn { width:100%; padding:14px; background:linear-gradient(135deg,#667eea,#764ba2); color:white; border:none; border-radius:10px; font-size:16px; font-weight:600; cursor:pointer; }
        .btn:hover { transform:scale(1.02); }
        .link { text-align:center; margin-top:18px; font-size:14px; color:#718096; }
        .link a { color:#667eea; text-decoration:none; font-weight:600; }
        .hint { font-size:11px; color:#a0aec0; margin-top:3px; }
    </style>
</head>
<body>
    <div class="box">
        <h3>📚 Daftar Anggota</h3>
        <p class="sub">Isi data dengan benar</p>
        <form method="POST">
            <div class="form-group">
                <label>👤 Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Nama lengkap" required>
            </div>
            <div class="form-group">
                <label>📧 Email</label>
                <input type="email" name="email" placeholder="Email aktif" required>
            </div>
            <div class="form-group">
                <label>🔑 Username</label>
                <input type="text" name="username" placeholder="Buat username" required>
                <div class="hint">Minimal 3 karakter</div>
            </div>
            <div class="form-group">
                <label>🔒 Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                <div class="hint">Minimal 6 karakter</div>
            </div>
            <div class="form-group">
                <label>✅ Konfirmasi Password</label>
                <input type="password" name="confirm_password" placeholder="Ulangi password" required>
            </div>
            <button type="submit" name="register" class="btn">🚀 Daftar</button>
        </form>
        <div class="link">Sudah punya akun? <a href="login.php">Login</a></div>
    </div>
</body>
</html>