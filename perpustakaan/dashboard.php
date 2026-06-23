<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// ============================================
// HITUNG STATISTIK (DENGAN PENGECEKAN ERROR)
// ============================================

// 1. Total Buku
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
$total_buku = $result ? mysqli_fetch_assoc($result)['total'] : 0;

// 2. Total Kategori
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori");
$total_kategori = $result ? mysqli_fetch_assoc($result)['total'] : 0;

// 3. Total Anggota
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='anggota'");
$total_anggota = $result ? mysqli_fetch_assoc($result)['total'] : 0;

// 4. Total Pinjaman Aktif
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dipinjam'");
$total_pinjam = $result ? mysqli_fetch_assoc($result)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Perpus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; display: flex; }
        
        /* SIDEBAR */
        .sidebar { width: 250px; background: linear-gradient(180deg, #2d3748, #1a202c); min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar .logo { color: white; font-size: 24px; font-weight: 700; text-align: center; padding: 20px 0; border-bottom: 1px solid #4a5568; margin-bottom: 20px; }
        .sidebar .logo i { color: #667eea; }
        .sidebar .menu { list-style: none; }
        .sidebar .menu li { margin-bottom: 5px; }
        .sidebar .menu li a { display: block; padding: 12px 15px; color: #a0aec0; text-decoration: none; border-radius: 10px; transition: 0.3s; }
        .sidebar .menu li a:hover, .sidebar .menu li a.active { background: #4a5568; color: white; }
        .sidebar .menu li a i { width: 25px; }
        
        /* MAIN CONTENT */
        .main { margin-left: 250px; padding: 30px; width: 100%; }
        .main .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; }
        .main .header h2 { color: #2d3748; }
        .main .header .user { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .main .header .user .badge { padding: 6px 16px; border-radius: 50px; font-size: 13px; font-weight: 600; background: #667eea; color: white; }
        .main .header .user a { color: #e53e3e; text-decoration: none; font-weight: 600; }
        
        /* STATS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stats .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stats .card h3 { font-size: 14px; color: #718096; font-weight: 600; }
        .stats .card .number { font-size: 32px; font-weight: 700; color: #2d3748; margin: 10px 0; }
        .stats .card a { color: #667eea; text-decoration: none; font-size: 14px; }
        .stats .card .icon { float: right; font-size: 40px; color: #e2e8f0; }
        
        /* TABLE */
        .table-container { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .table-container h3 { margin-bottom: 15px; color: #2d3748; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f7fafc; }
        th { padding: 12px; text-align: left; font-size: 13px; color: #4a5568; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        tr:hover { background: #f7fafc; }
        .status { padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .status-dipinjam { background: #fefcbf; color: #975a16; }
        .status-dikembalikan { background: #c6f6d5; color: #22543d; }
        
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .logo span { display: none; }
            .sidebar .menu li a span { display: none; }
            .main { margin-left: 60px; }
            .stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> <span>E-Perpus</span></div>
        <ul class="menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="buku.php"><i class="fas fa-book"></i> <span>Buku</span></a></li>
            <li><a href="pinjam.php"><i class="fas fa-hand-holding-heart"></i> <span>Peminjaman</span></a></li>
            <li><a href="riwayat.php"><i class="fas fa-clock"></i> <span>Riwayat</span></a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <li><a href="anggota.php"><i class="fas fa-users"></i> <span>Anggota</span></a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <div class="header">
            <h2><i class="fas fa-home"></i> Dashboard</h2>
            <div class="user">
                <span>Selamat Datang, <b><?= $_SESSION['nama'] ?></b></span>
                <span class="badge"><?= strtoupper($_SESSION['role']) ?></span>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="stats">
            <div class="card">
                <div class="icon"><i class="fas fa-book"></i></div>
                <h3>Jumlah Buku</h3>
                <div class="number"><?= $total_buku ?></div>
                <a href="buku.php">Lihat →</a>
            </div>
            <div class="card">
                <div class="icon"><i class="fas fa-tags"></i></div>
                <h3>Kategori</h3>
                <div class="number"><?= $total_kategori ?></div>
                <a href="buku.php">Lihat →</a>
            </div>
            <div class="card">
                <div class="icon"><i class="fas fa-users"></i></div>
                <h3>Anggota</h3>
                <div class="number"><?= $total_anggota ?></div>
                <a href="anggota.php">Lihat →</a>
            </div>
            <div class="card">
                <div class="icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h3>Pinjaman Aktif</h3>
                <div class="number"><?= $total_pinjam ?></div>
                <a href="pinjam.php">Lihat →</a>
            </div>
        </div>

        <!-- RIWAYAT PEMINJAMAN -->
        <div class="table-container">
            <h3><i class="fas fa-clock"></i> Riwayat Peminjaman</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Kode Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Wajib Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT p.*, u.nama_lengkap, b.judul, b.kode_buku 
                              FROM peminjaman p 
                              JOIN users u ON p.id_user = u.id_user 
                              JOIN buku b ON p.id_buku = b.id_buku 
                              ORDER BY p.tgl_pinjam DESC LIMIT 10";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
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
                            <span class="status <?= $row['status'] == 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center;padding:30px;color:#a0aec0;'>Belum ada data peminjaman</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>