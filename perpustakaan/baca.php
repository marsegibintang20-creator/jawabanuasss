<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$id_buku = $_GET['id_buku'];
$id_user = $_SESSION['id_user'];

// Validasi Akses
$cek_akses = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_user = $id_user AND id_buku = $id_buku AND status = 'dipinjam'");
if (mysqli_num_rows($cek_akses) == 0) {
    echo "<script>alert('Akses ditolak. Pinjam bukunya terlebih dahulu!'); window.location='dashboard.php';</script>";
    exit;
}

$query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = $id_buku");
$buku = mysqli_fetch_assoc($query_buku);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membaca: <?php echo $buku['judul']; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background-color: #fbf6ef; color: #2d2d2d; line-height: 1.8; transition: background 0.3s, color 0.3s; }
        
        /* Toolbar Atas */
        .reader-tools { font-family: 'Segoe UI', sans-serif; background: #fff; padding: 12px 30px; position: fixed; top: 0; left: 0; right: 0; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 1000; transition: background 0.3s; }
        .btn-back { text-decoration: none; color: #1e3c72; font-weight: bold; font-size: 15px; }
        .controls { display: flex; gap: 15px; align-items: center; }
        .btn-tool { padding: 6px 12px; border: 1px solid #ccc; background: white; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500; }
        .btn-tool:hover { background: #f0f0f0; }
        
        /* Kontainer Buku */
        .reader-container { max-width: 750px; margin: 100px auto 60px auto; padding: 0 25px; }
        .book-header { text-align: center; margin-bottom: 40px; font-family: 'Segoe UI', sans-serif; }
        .book-header h1 { font-size: 32px; color: #111; margin-bottom: 10px; transition: color 0.3s; }
        .book-header p { color: #666; font-style: italic; }
        
        /* Isi Lembaran Buku */
        .book-content { font-size: 18px; text-align: justify; white-space: pre-line; transition: font-size 0.2s; }

        /* Gaya Khusus Mode Malam (Dark Mode) */
        body.dark-mode { background-color: #121212; color: #e0e0e0; }
        .reader-tools.dark-mode { background-color: #1e1e1e; border-bottom: 1px solid #333; box-shadow: none; }
        .reader-tools.dark-mode .btn-back { color: #38bdf8; }
        .reader-tools.dark-mode .btn-tool { background: #2d2d2d; color: white; border-color: #444; }
        .reader-tools.dark-mode .btn-tool:hover { background: #3d3d3d; }
        .book-header.dark-mode h1 { color: white; }
        .book-header.dark-mode p { color: #aaa; }
    </style>
</head>
<body>

    <div class="reader-tools" id="toolbar">
        <a href="dashboard.php" class="btn-back">⬅ Keluar Ruang Baca</a>
        <div class="controls">
            <button class="btn-tool" onclick="ubahUkuran(1)">A+</button>
            <button class="btn-tool" onclick="ubahUkuran(-1)">A-</button>
            <button class="btn-tool" id="modeBtn" onclick="toggleDarkMode()">🌙 Mode Malam</button>
        </div>
    </div>

    <div class="reader-container">
        <div class="book-header" id="bHeader">
            <h1><?php echo $buku['judul']; ?></h1>
            <p>Karya Tulis: <?php echo $buku['penulis']; ?></p>
        </div>
        <hr style="margin-bottom: 30px; border: 0; border-top: 1px solid #ddd;">
        
        <div class="book-content" id="kontenBuku">
            <?php echo $buku['isi_buku']; ?>
        </div>
    </div>

    <script>
        let currentFontSize = 18;
        const konten = document.getElementById('kontenBuku');
        
        // Fungsi Ubah Ukuran Tulisan
        function ubahUkuran(aksi) {
            currentFontSize += aksi;
            if (currentFontSize < 14) currentFontSize = 14; // Batas minimal kecil
            if (currentFontSize > 28) currentFontSize = 28; // Batas maksimal besar
            konten.style.fontSize = currentFontSize + 'px';
        }

        // Fungsi Ganti Tema Mode Terang / Gelap
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            document.getElementById('toolbar').classList.toggle('dark-mode');
            document.getElementById('bHeader').classList.toggle('dark-mode');
            
            const btn = document.getElementById('modeBtn');
            if (document.body.classList.contains('dark-mode')) {
                btn.innerHTML = "☀️ Mode Terang";
            } else {
                btn.innerHTML = "🌙 Mode Malam";
            }
        }
    </script>
</body>
</html>