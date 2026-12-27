<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

?>
<link rel="stylesheet" href="style.css">
<?php

$jml_produk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'] ?? 0;
$jml_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transaksi"))['total'] ?? 0;
$pendapatan    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga), 0) AS total FROM transaksi"))['total'] ?? 0;

mysqli_close($conn);
include 'includes/header.php';
?>

<div class="card">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h2>
    <p class="text-muted mt-1">
        Anda login sebagai <strong><?= strtoupper(htmlspecialchars($_SESSION['role'])); ?></strong>.
        Kelola katalog buket dan pantau pesanan masuk dari halaman ini.
    </p>
</div>

<div class="dashboard-grid">
    <div class="card text-center">
        <h3>Total Paket Buket</h3>
        <p class="stat-number-pink"><?= (int)$jml_produk; ?></p>
        <a href="produk.php" class="btn btn-primary btn-sm">Kelola Data Buket</a>
    </div>
    <div class="card text-center">
        <h3>Total Pesanan Masuk</h3>
        <p class="stat-number-green"><?= (int)$jml_transaksi; ?></p>
        <p class="stat-sub">Total Omzet: <strong><?= rupiah($pendapatan); ?></strong></p>
        <a href="laporan.php" class="btn btn-success btn-sm">Lihat Riwayat Transaksi</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>