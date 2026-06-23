<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// PROSES PINJAM BUKU
if (isset($_POST['pinjam'])) {
    $id_buku = (int)$_POST['id_buku'];
    $id_user = $_SESSION['id_user'];
    $tgl_pinjam = date('Y-m-d');
    $tgl_wajib_kembali = date('Y-m-d', strtotime('+7 days'));
    
    // Cek stok
    $cek = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = $id_buku");
    $data = mysqli_fetch_assoc($cek);
    
    if ($data['stok'] > 0) {
        // Kurangi stok
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");
        
        // Insert peminjaman
        $query = "INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, tgl_wajib_kembali, status) 
                  VALUES ($id_user, $id_buku, '$tgl_pinjam', '$tgl_wajib_kembali', 'Dipinjam')";
        
        if (mysqli_query($conn, $query)) {
            // Update status buku jadi Dipinjam
            mysqli_query($conn, "UPDATE buku SET status = 'Dipinjam' WHERE id_buku = $id_buku");
            echo "<script>alert('✅ Buku berhasil dipinjam!'); window.location='pinjam.php';</script>";
        }
    } else {
        echo "<script>alert('⚠️ Stok buku habis!');</script>";
    }
}

// PROSES KEMBALIKAN BUKU
if (isset($_GET['kembali'])) {
    $id_peminjaman = (int)$_GET['kembali'];
    
    // Ambil data peminjaman
    $query = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_peminjaman = $id_peminjaman");
    $data = mysqli_fetch_assoc($query);
    $id_buku = $data['id_buku'];
    
    // Update status peminjaman
    mysqli_query($conn, "UPDATE peminjaman SET 
                         tgl_kembali = CURDATE(), 
                         status = 'Dikembalikan' 
                         WHERE id_peminjaman = $id_peminjaman");
    
    // Tambah stok buku
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1, status = 'In Stock' WHERE id_buku = $id_buku");
    
    echo "<script>alert('✅ Buku berhasil dikembalikan!'); window.location='pinjam.php';</script>";
}

// Hitung jumlah pinjaman aktif user
$id_user = $_SESSION['id_user'];
$total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user AND status = 'Dipinjam'"))['total'];
$max_pinjam = 3; // Maksimal 3 buku
?>
<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman - E-Perpus</title>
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
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; }
        .header h2 { color: #2d3748; }
        .header .info { background: white; padding: 10px 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .header .info span { font-weight: 600; color: #667eea; }
        
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .card h3 { margin-bottom: 15px; color: #2d3748; }
        
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .book-item { background: #f7fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #667eea; }
        .book-item h4 { color: #2d3748; margin-bottom: 5px; }
        .book-item .kode { font-size: 12px; color: #718096; }
        .book-item .status { display: inline-block; padding: 3px 10px; border-radius: 50px; font-size: 12px; font-weight: 600; margin-top: 10px; }
        .status-stock { background: #c6f6d5; color: #22543d; }
        .status-dipinjam { background: #fefcbf; color: #975a16; }
        .btn-pinjam { background: #667eea; color: white; padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; margin-top: 10px; }
        .btn-pinjam:hover { background: #5a67d8; }
        .btn-pinjam:disabled { background: #a0aec0; cursor: not-allowed; }
        .btn-kembali { background: #48bb78; color: white; padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; text-decoration: none; display: inline-block; }
        .btn-kembali:hover { background: #38a169; }
        
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f7fafc; }
        th { padding: 12px; text-align: left; font-size: 13px; color: #4a5568; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .badge-status { padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .badge-dipinjam { background: #fefcbf; color: #975a16; }
        .badge-dikembalikan { background: #c6f6d5; color: #22543d; }
        
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .logo span { display: none; }
            .sidebar .menu li a span { display: none; }
            .main { margin-left: 60px; }
            .book-grid { grid-template-columns: 1fr; }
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
            <li><a href="pinjam.php" class="active"><i class="fas fa-hand-holding-heart"></i> <span>Peminjaman</span></a></li>
            <li><a href="riwayat.php"><i class="fas fa-clock"></i> <span>Riwayat</span></a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <li><a href="anggota.php"><i class="fas fa-users"></i> <span>Anggota</span></a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="header">
            <h2><i class="fas fa-hand-holding-heart"></i> Form Pinjam Buku</h2>
            <div class="info">
                <i class="fas fa-user"></i> <?= $_SESSION['nama'] ?> | 
                Pinjaman Aktif: <span><?= $total_pinjam ?></span> / <?= $max_pinjam ?>
            </div>
        </div>

        <!-- DAFTAR BUKU YANG BISA DIPINJAM -->
        <div class="card">
            <h3><i class="fas fa-book-open"></i> Buku yang akan dipinjam</h3>
            <?php if ($total_pinjam >= $max_pinjam): ?>
                <div style="background:#fed7d7;padding:15px;border-radius:8px;color:#742a2a;margin-bottom:15px;">
                    <i class="fas fa-exclamation-circle"></i> Anda sudah mencapai batas maksimal peminjaman (<?= $max_pinjam ?> buku)!
                </div>
            <?php endif; ?>
            
            <div class="book-grid">
                <?php
                $query = "SELECT b.*, k.nama_kategori FROM buku b 
                          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                          WHERE b.stok > 0 ORDER BY b.judul";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)):
                ?>
                <div class="book-item">
                    <h4><?= $row['judul'] ?></h4>
                    <div class="kode">Kode: <?= $row['kode_buku'] ?></div>
                    <div class="kode">Pengarang: <?= $row['pengarang'] ?></div>
                    <div class="kode">Kategori: <?= $row['nama_kategori'] ?? '-' ?></div>
                    <span class="status status-stock">In Stock (<?= $row['stok'] ?>)</span>
                    <br>
                    <?php if ($total_pinjam < $max_pinjam): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_buku" value="<?= $row['id_buku'] ?>">
                        <button type="submit" name="pinjam" class="btn-pinjam" onclick="return confirm('Pinjam buku ini?')">
                            <i class="fas fa-hand-holding-heart"></i> Pinjam Buku
                        </button>
                    </form>
                    <?php else: ?>
                    <button class="btn-pinjam" disabled><i class="fas fa-lock"></i> Penuh</button>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- RIWAYAT PEMINJAMAN SAYA -->
        <div class="card">
            <h3><i class="fas fa-list"></i> Pinjaman Saya</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Kode Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Wajib Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT p.*, b.judul, b.kode_buku 
                              FROM peminjaman p 
                              JOIN buku b ON p.id_buku = b.id_buku 
                              WHERE p.id_user = $id_user 
                              ORDER BY p.tgl_pinjam DESC";
                    $result = mysqli_query($conn, $query);
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['kode_buku'] ?></td>
                        <td><?= date('Y-m-d', strtotime($row['tgl_pinjam'])) ?></td>
                        <td><?= date('Y-m-d', strtotime($row['tgl_wajib_kembali'])) ?></td>
                        <td>
                            <span class="badge-status <?= $row['status'] == 'Dipinjam' ? 'badge-dipinjam' : 'badge-dikembalikan' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Dipinjam'): ?>
                                <a href="?kembali=<?= $row['id_peminjaman'] ?>" onclick="return confirm('Kembalikan buku ini?')" class="btn-kembali">
                                    <i class="fas fa-undo"></i> Kembali
                                </a>
                            <?php else: ?>
                                <span style="color:#a0aec0;">Sudah</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>