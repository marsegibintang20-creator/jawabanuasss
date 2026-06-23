<?php
$host = 'sql210.infinityfree.com';
$user = 'if0_42247349';
$pass = 'B1nt4ng20';
$db   = 'if0_42247349_eperpus';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>