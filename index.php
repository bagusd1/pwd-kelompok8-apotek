<?php

require_once "config/cek_login.php";
require_once "config/koneksi.php";

//untuk obat
$q_obat = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM obat");
$d_obat = mysqli_fetch_assoc($q_obat);
$total_obat = $d_obat["jml"];

//untuk transaksi
$q_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM transaksi WHERE DATE(tanggal) = CURDATE()");
$d_transaksi = mysqli_fetch_assoc($q_transaksi); 
$total_transaksi = $d_transaksi["jml"];

require_once "includes/header.php";

?>

<div class="card">
    <h1>Dashboard</h1>
    <p>Selamat Datang, <strong> <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></p>
</div>

<div class="stats-grid">
    <div class="card">
        <h3>Total Jenis Obat</h3>
        <p><?php echo (int) $total_obat; ?></p>
    </div>
    <div class="card">
        <h3>Transaksi Hari Ini</h3>
        <p><?php echo (int) $total_transaksi;?></p>
    </div>
</div>

<div class="card">
    <h3>Menu Cepat</h3>
    <a href="transaksi/tambah.php" class="btn btn-primary">Buka Kasir Transaksi</a>
    <a href="obat/index.php" class="btn btn-primary">Kelola Data Obat</a>
</div>

<?php require_once "includes/footer.php"; ?>