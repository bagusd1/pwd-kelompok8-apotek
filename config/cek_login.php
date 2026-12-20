<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_user"])) {
    header("Location: /pwd-kelompok8-apotek/login.php?status=harus_login");
    exit;
}