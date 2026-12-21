<?php
require_once 'koneksi.php';

$akun = [
    ['owner', 'owner123', 'Pemilik AFN', 'owner'],
    ['admin', 'admin123', 'Admin AFN', 'admin']
];

$stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    die("Query prepare gagal: " . mysqli_error($conn));
}

foreach ($akun as $a) {
    $hash = password_hash($a[1], PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt, "ssss", $a[0], $hash, $a[2], $a[3]);
    if (!mysqli_stmt_execute($stmt)) {
        echo "Gagal membuat akun {$a[0]}: " . mysqli_stmt_error($stmt) . "<br>";
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
echo "Akun Owner (owner/owner123) dan Admin (admin/admin123) berhasil dibuat!";
?>