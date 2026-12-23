<?php
session_start();
require_once "config/koneksi.php";

// 1. Hanya boleh lewat POST dari tombol login
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil input (password tidak di-trim)
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || $password === "") {
    $_SESSION["login_error"] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

// 3. Cari pengguna berdasarkan username (prepared statement)
$sql = "SELECT id_user, username, password, nama_lengkap FROM user WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$user = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

// 4. Periksa password dengan password_verify()
if ($user && password_verify($password, $user["password"])) {
    // Ganti ID session untuk mencegah session fixation
    session_regenerate_id(true);

    $_SESSION["id_user"] = (int) $user["id_user"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

    header("Location: index.php");
    exit;
}

// 5. Gagal: pesan sengaja dibuat umum
$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;
