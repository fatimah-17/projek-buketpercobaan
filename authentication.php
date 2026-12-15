<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["login"])) {
    header("Location: login.php");
    exit;
}

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || $password === "") {
    $_SESSION["login_error"] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

$sql  = "SELECT id_admin, username, password, nama_lengkap FROM admin WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$user = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user  = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);
    $_SESSION["id_admin"]     = (int) $user["id_admin"];
    $_SESSION["username"]     = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];
    header("Location: dashboard.php");
    exit;
}

$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;