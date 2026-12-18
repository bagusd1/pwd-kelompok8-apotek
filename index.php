<?php

require_once "config/cek_login.php";
require_once "config/koneksi.php";
require_once "includes/header.php";

?>

<div class="card">
    <h1>Dashboard</h1>
    <p>Selamat Datang, <strong> <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></p>
</div>

<h3>Menu Cepat</h3>
<a href="transaksi/tambah.php">Buka Kasir Transaksi</a>
<a href="obat/index.php">Kelola Data Obat</a>

<?php require_once "includes/footer.php"; ?>