<?php
session_start();
include 'koneksi.php';

// Proteksi: Kalau bukan admin, tendang ke login
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// PROSES TAMBAH BUKU BARU
if (isset($_POST['tambah_buku'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $sinopsis = $_POST['sinopsis'];
    $isi_buku = $_POST['isi_buku'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO buku (judul, penulis, sinopsis, isi_buku, stok) VALUES ('$judul', '$penulis', '$sinopsis', '$isi_buku', $stok)";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Buku berhasil ditambahkan!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah buku!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin Perpustakaan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f6f9; padding-bottom: 5px; }
        .navbar { background: #111827; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #ff4d4d; text-decoration: none; font-weight: bold; border: 1px solid #ff4d4d; padding: 6px 12px; border-radius: 4px; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; display: flex; gap: 20px; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-box { width: 35%; }
        .table-box { width: 65%; }
        h3 { margin-bottom: 15px; color: #111827; border-left: 4px solid #0284c7; padding-left: 8px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #0284c7; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>🛡️ Panel Admin Perpustakaan</h2>
        <a href="logout.php">Log Out</a>
    </div>

    <div class="container">
        <div class="box form-box">
            <h3>➕ Tambah Buku Baru</h3>
            <form method="POST">
                <input type="text" name="judul" placeholder="Judul Buku" required>
                <input type="text" name="penulis" placeholder="Nama Penulis" required>
                <textarea name="sinopsis" placeholder="Sinopsis Singkat" rows="3" required></textarea>
                <textarea name="isi_buku" placeholder="Teks Isi Buku Lengkap" rows="6" required></textarea>
                <input type="number" name="stok" placeholder="Jumlah Stok" required>
                <button type="submit" name="tambah_buku">Simpan ke Katalog</button>
            </form>
        </div>

        <div class="box table-box">
            <h3>📊 Riwayat & Log Peminjaman Semua User</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "
                        SELECT u.nama_lengkap, b.judul, p.tgl_pinjam, p.status 
                        FROM peminjaman p
                        JOIN users u ON p.id_user = u.id_user
                        JOIN buku b ON p.id_buku = b.id_buku
                        ORDER BY p.id_pinjam DESC
                    ");
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='4' style='text-align:center; color:gray;'>Belum ada riwayat transaksi.</td></tr>";
                    }
                    while ($row = mysqli_fetch_assoc($query)) {
                        $color = ($row['status'] == 'dipinjam') ? 'orange' : 'green';
                        echo "<tr>
                                <td>{$row['nama_lengkap']}</td>
                                <td><b>{$row['judul']}</b></td>
                                <td>{$row['tgl_pinjam']}</td>
                                <td style='color:$color; font-weight:bold;'>{$row['status']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>