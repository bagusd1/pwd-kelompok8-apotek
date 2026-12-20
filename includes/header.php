<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Kelompok 8</title>
    <link rel="stylesheet" href="/pwd-kelompok8-apotek/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">Apotek Kelompok 8</div>
        <div class="nav-links">
            <a href="/pwd-kelompok8-apotek/index.php">Dashboard</a>
            <a href="/pwd-kelompok8-apotek/obat/index.php">Data Obat</a>
            <a href="/pwd-kelompok8-apotek/transaksi/tambah.php">Kasir</a>
            <a href="/pwd-kelompok8-apotek/transaksi/index.php">Riwayat</a>
        </div>

        <div class="nav-user">
            <span>Halo, <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></span>
            <form action="/pwd-kelompok8-apotek/logout.php" method="POST" style="display:inline;">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>
    <main class="container">