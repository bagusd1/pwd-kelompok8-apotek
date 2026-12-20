<?php
session_start();

if (isset($_SESSION["id_user"])) {
    header("Location: index.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Apotek</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="card">
            <h2>Login Sistem Apotek</h2>

            <?php if ($error !== "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } elseif ($status === "logout") { ?>
                <div class="alert alert-success">Anda berhasil logout.</div>
            <?php } elseif ($status === "harus_login") { ?>
                <div class="alert alert-danger">Silakan login terlebih dahulu.</div>
            <?php } ?>

            <form action="proses_login.php" method="POST" onsubmit="return validasiLogin()">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" maxlength="100">
                </div>

                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>
    <script src="assets/js/validasi.js"></script>
</body>
</html>
