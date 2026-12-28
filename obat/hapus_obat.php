<?php
require_once __DIR__ . '/../config/cek_login.php';
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php?status=id_tidak_valid");
    exit;
}

$query = "DELETE FROM obat WHERE id_obat = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?status=terhapus");
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menghapus data: " . $err);
}
?>