<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

$id = (int) ($_GET['id'] ?? $_POST['id_obat'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?status=id_tidak_valid');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = mysqli_real_escape_string($koneksi, trim($_POST['nama_obat'] ?? ''));
    $satuan    = mysqli_real_escape_string($koneksi, trim($_POST['satuan'] ?? ''));
    $harga     = (int) ($_POST['harga'] ?? 0);
    $stok      = (int) ($_POST['stok'] ?? 0);

    if ($nama_obat === '' || $satuan === '' || $harga <= 0 || $stok < 0) {
        $error = 'Lengkapi semua data dengan benar.';
    } else {
        $query = "UPDATE obat
                  SET nama_obat = '$nama_obat', satuan = '$satuan', harga = $harga, stok = $stok
                  WHERE id_obat = $id";

        if (mysqli_query($koneksi, $query)) {
            header('Location: index.php?status=terupdate');
            exit;
        } else {
            $error = 'Gagal mengubah data: ' . mysqli_error($koneksi);
        }
    }
}

$hasil = mysqli_query($koneksi, "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat WHERE id_obat = $id");
$data  = mysqli_fetch_assoc($hasil);

if (!$data) {
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}

require_once '../includes/header.php';
?>

<div class="card">
    <h2>Edit Data Obat</h2>
    <a href="index.php">Kembali</a>

    <?php if ($error !== '') { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php } ?>

    <form action="edit_obat.php?id=<?= (int) $data['id_obat']; ?>" method="POST">
        <input type="hidden" name="id_obat" value="<?= (int) $data['id_obat']; ?>">

        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" value="<?= htmlspecialchars($data['nama_obat']); ?>" maxlength="100" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" value="<?= htmlspecialchars($data['satuan']); ?>" maxlength="30" required>
        </div>

        <div class="form-group">
        <label>Harga</label>
        <input type="number" name="harga" value="<?= (int) $data['harga']; ?>" min="1" required>
        </div>

        <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" value="<?= (int) $data['stok']; ?>" min="0" required>
        </div>

        <button class="btn btn-primary" type="submit" name="update">Update</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>