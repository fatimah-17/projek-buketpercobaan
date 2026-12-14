<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cek_login() {
    if (!isset($_SESSION['id_admin'])) {
        header("Location: login.php?status=harus_login");
        exit;
    }
}

function rupiah($angka) {
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}