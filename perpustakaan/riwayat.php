<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat - E-Perpus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; display: flex; }
        
        .sidebar { width: 250px; background: linear-gradient(180deg, #2d3748, #1a202c); min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar .logo { color: white; font-size: 24px; font-weight: 700; text-align: center; padding: 20px 0; border-bottom: 1px solid #4a5568; margin-bottom: 20px; }
        .sidebar .logo i { color: #667eea; }
        .sidebar .menu { list-style: none; }
        .sidebar .menu li { margin-bottom: 5px; }
        .sidebar .menu li a { display: block; padding: 12px 15px; color: #a0aec0; text-decoration: none; border-radius: 10px; transition: 0.3s; }
        .sidebar .menu li a:hover, .sidebar .menu li a.active { background: #4a5568; color: white; }
        .sidebar .menu li a i { width: 25px; }
        
        .main { margin-left: 250px; padding: 30px; width: 100%; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h2 { color: #2d3748; }
        
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card h3 { margin-bottom: 15px; color: #2d3748; }
        
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f7fafc; }
        th { padding: 12px; text-align: left; font-size: 13px; color: #4a5568; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .badge-status { padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .badge-dipinjam { background: #fefcbf; color: #975a16; }
        .badge-dikembalikan { background: #c6f6d5; color: #22543d; }
        
        .footer { text-align: center; margin-top: 20px; color: #a0aec0; font-size: 14px; }
        
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .logo span { display: none; }
            .sidebar .menu li a span { display: none; }
            .main { margin-left: 60px; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> <span>E-Perpus</span></div>
        <ul class="menu">
            <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="buku.php"><i class="fas fa-book"></i> <span>Buku</span></a></li>
            <li><a href="pinjam.php"><i class="fas fa-hand-holding-heart"></i> <span>Peminjaman</span></a></li>
            <li><a href="riwayat.php" class="active"><i class="fas fa-clock"></i> <span>Riwayat</span></a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <li><a href="anggota.php"><i class="fas fa-users"></i> <span>Anggota</span></a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="header">
            <h2><i class="fas fa-clock"></i> Daftar Riwayat Peminjaman</h2>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Kode Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Wajib Kembali</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($_SESSION['role'] === 'admin') {
                        $query = "SELECT p.*, u.nama_lengkap, b.judul, b.kode_buku 
                                  FROM peminjaman p 
                                  JOIN users u ON p.id_user = u.id_user 
                                  JOIN buku b ON p.id_buku = b.id_buku 
                                  ORDER BY p.tgl_pinjam DESC";
                    } else {
                        $query = "SELECT p.*, u.nama_lengkap, b.judul, b.kode_buku 
                                  FROM peminjaman p 
                                  JOIN users u ON p.id_user = u.id_user 
                                  JOIN buku b ON p.id_buku = b.id_buku 
                                  WHERE p.id_user = $id_user 
                                  ORDER BY p.tgl_pinjam DESC";
                    }
                    $result = mysqli_query($conn, $query);
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['kode_buku'] ?></td>
                        <td><?= date('Y-m-d', strtotime($row['tgl_pinjam'])) ?></td>
                        <td><?= date('Y-m-d', strtotime($row['tgl_wajib_kembali'])) ?></td>
                        <td><?= $row['tgl_kembali'] ? date('Y-m-d', strtotime($row['tgl_kembali'])) : '-' ?></td>
                        <td>
                            <span class="badge-status <?= $row['status'] == 'Dipinjam' ? 'badge-dipinjam' : 'badge-dikembalikan' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="footer">
                <i class="fas fa-book"></i> E-Perpus - <?= date('Y') ?>
            </div>
        </div>
    </div>
</body>
</html>