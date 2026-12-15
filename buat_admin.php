<?php
require_once "koneksi.php";

$username     = "admin";
$password     = "admin1234"; 
$nama_lengkap = "Administrator AFN";

$sql_cek  = "SELECT id_admin FROM admin WHERE username = ?";
$stmt_cek = mysqli_prepare($conn, $sql_cek);
mysqli_stmt_bind_param($stmt_cek, "s", $username);
mysqli_stmt_execute($stmt_cek);
$hasil     = mysqli_stmt_get_result($stmt_cek);
$sudah_ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt_cek);

if ($sudah_ada) {
    $pesan = "Username sudah ada, akun tidak ditambahkan lagi.";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql_ins  = "INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)";
    $stmt_ins = mysqli_prepare($conn, $sql_ins);
    mysqli_stmt_bind_param($stmt_ins, "sss", $username, $hash, $nama_lengkap);

    if (mysqli_stmt_execute($stmt_ins)) {
        $pesan = "Akun admin berhasil dibuat! Segera HAPUS file buat_admin.php demi keamanan.";
    } else {
        $pesan = "Gagal membuat akun: " . mysqli_stmt_error($stmt_ins);
    }
    mysqli_stmt_close($stmt_ins);
}

mysqli_close($conn);
echo htmlspecialchars($pesan);