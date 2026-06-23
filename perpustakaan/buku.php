<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// TAMBAH BUKU
if (isset($_POST['tambah_buku'])) {
    $kode_buku = mysqli_real_escape_string($conn, $_POST['kode_buku']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $id_kategori = (int)$_POST['id_kategori'];
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $stok = (int)$_POST['stok'];
    
    $query = "INSERT INTO buku (kode_buku, judul, pengarang, id_kategori, penerbit, tahun_terbit, stok, status) 
              VALUES ('$kode_buku', '$judul', '$pengarang', $id_kategori, '$penerbit', $tahun_terbit, $stok, 'In Stock')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Buku berhasil ditambahkan!'); window.location='buku.php';</script>";
    }
}

// HAPUS BUKU
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");
    echo "<script>alert('🗑️ Buku dihapus!'); window.location='buku.php';</script>";
}

// EDIT BUKU
if (isset($_POST['edit_buku'])) {
    $id = (int)$_POST['id_buku'];
    $kode_buku = mysqli_real_escape_string($conn, $_POST['kode_buku']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $id_kategori = (int)$_POST['id_kategori'];
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $stok = (int)$_POST['stok'];
    
    $query = "UPDATE buku SET 
              kode_buku='$kode_buku', judul='$judul', pengarang='$pengarang', 
              id_kategori=$id_kategori, penerbit='$penerbit', tahun_terbit=$tahun_terbit, stok=$stok 
              WHERE id_buku=$id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Buku berhasil diupdate!'); window.location='buku.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buku - E-Perpus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; display: flex; }
        
        /* SIDEBAR SAMA KAYAK DASHBOARD */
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
        
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .card h3 { margin-bottom: 15px; color: #2d3748; }
        
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 13px; font-weight: 600; color: #4a5568; }
        .form-group input, .form-group select { padding: 10px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; }
        .btn-primary { background: #667eea; color: white; padding: 10px 25px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: #5a67d8; }
        
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f7fafc; }
        th { padding: 12px; text-align: left; font-size: 13px; color: #4a5568; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .btn-edit { background: #48bb78; color: white; padding: 5px 12px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-edit:hover { background: #38a169; }
        .btn-delete { background: #fc8181; color: white; padding: 5px 12px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-delete:hover { background: #e53e3e; }
        .status { padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .status-stock { background: #c6f6d5; color: #22543d; }
        .status-dipinjam { background: #fefcbf; color: #975a16; }
        
        /* MODAL EDIT */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; width: 500px; max-width: 90%; }
        .modal-content h3 { margin-bottom: 20px; }
        .modal-content .form-group { margin-bottom: 10px; }
        .modal-content .form-group input, .modal-content .form-group select { width: 100%; }
        .btn-close { background: #a0aec0; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; }
        .btn-save { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
        
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar .logo span { display: none; }
            .sidebar .menu li a span { display: none; }
            .main { margin-left: 60px; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> <span>E-Perpus</span></div>
        <ul class="menu">
            <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="buku.php" class="active"><i class="fas fa-book"></i> <span>Buku</span></a></li>
            <li><a href="pinjam.php"><i class="fas fa-hand-holding-heart"></i> <span>Peminjaman</span></a></li>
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
            <h2><i class="fas fa-book"></i> Daftar Buku</h2>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn-primary">
                <i class="fas fa-plus"></i> Tambah Buku
            </button>
            <?php endif; ?>
        </div>

        <!-- LIST BUKU -->
        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT b.*, k.nama_kategori FROM buku b 
                                  LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                                  ORDER BY b.id_buku DESC";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><b><?= $row['kode_buku'] ?></b></td>
                            <td><?= $row['judul'] ?></td>
                            <td><?= $row['pengarang'] ?></td>
                            <td><?= $row['nama_kategori'] ?? '-' ?></td>
                            <td><?= $row['stok'] ?></td>
                            <td>
                                <span class="status <?= $row['status'] == 'In Stock' ? 'status-stock' : 'status-dipinjam' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <td>
                                <button onclick="editBuku(<?= $row['id_buku'] ?>)" class="btn-edit"><i class="fas fa-edit"></i></button>
                                <a href="?hapus=<?= $row['id_buku'] ?>" onclick="return confirm('Yakin hapus?')" class="btn-delete"><i class="fas fa-trash"></i></a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH BUKU -->
    <div id="modalTambah" class="modal" style="display:none;">
        <div class="modal-content">
            <h3><i class="fas fa-plus"></i> Tambah Buku</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Kode Buku</label>
                    <input type="text" name="kode_buku" placeholder="Contoh: LSK-01" required>
                </div>
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" placeholder="Judul buku" required>
                </div>
                <div class="form-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" placeholder="Nama pengarang" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">Pilih Kategori</option>
                        <?php
                        $kat = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kat)):
                        ?>
                        <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" placeholder="Nama penerbit">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" placeholder="2024">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="Jumlah stok" min="1" required>
                </div>
                <div style="margin-top:15px;">
                    <button type="button" onclick="document.getElementById('modalTambah').style.display='none'" class="btn-close">Batal</button>
                    <button type="submit" name="tambah_buku" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editBuku(id) {
            alert('Fitur edit akan segera hadir!');
        }
    </script>
</body>
</html>