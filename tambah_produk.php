<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['simpan'])) {
    $kode_paket = isset($_POST['kode_paket']) ? trim($_POST['kode_paket']) : '';
    $nama_buket = isset($_POST['nama_buket']) ? trim($_POST['nama_buket']) : '';
    $harga_raw = isset($_POST['harga']) ? trim($_POST['harga']) : '';
    $stok_raw = isset($_POST['stok']) ? trim($_POST['stok']) : '';

    if (empty($kode_paket)) {
        $errors[] = "Kode paket tidak boleh kosong.";
    }
    if (empty($nama_buket)) {
        $errors[] = "Nama buket tidak boleh kosong.";
    }
    if ($harga_raw === "" || !ctype_digit($harga_raw) || (int) $harga_raw <= 0)  {
        $errors[] = "Harga harus berupa angka lebih dari 0.";
    }
    if ($stok_raw === "" || !ctype_digit($stok_raw)) {
        $errors[] = "Stok harus berupa angka (minimal 0).";
    }

    if (empty($errors)) {
        $harga = (int) $harga_raw;
        $stok = (int) $stok_raw;
        $nama_foto = 'no-image.svg';

        if (!empty($_FILES['foto']['name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXENTENSION);
        }

        $sql = "INSERT INTO produk (kode_paket, nama_buket, harga, stok, foto) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssiis", $kode_paket, $nama_buket, $harga, $stok, $nama_foto);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: produk.php?status=tambah_sukses");
            exit;
        }
    }
}

include 'includes/header.php';
?>

<div class="card card-md">
    <h2>Tambah Paket Buket Baru</h2>
    <hr class="divider">

    <?php if (!empty($errors)) : ?>
        <div class="alert alert-danger">
            <ul class="list-error">
                <?php foreach ($errors as $err) : ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="tambah_produk.php" method="POST" enctype="multipart/form-data" id="formProduk">
        <div class="form-group">
            <label for="kode_paket">Kode Paket *</label>
            <input type="text" name="kode_paket" id="kode_paket" class="form-control" placeholder="Contoh : Paket G" value="<?= htmlspecialchars($_POST['kode_paket'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="nama_buket">Nama Buket *</label>
            <input type="text" name="nama_buket" id="nama_buket" class="form-control" placeholder="Contoh : Buket Matahari" value="<?= htmlspecialchars($_POST['nama_buket'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp) *</label>
            <input type="number" name="harga" id="harga" class="form-control" placeholder="Contoh : 75000" value="<?= htmlspecialchars($_POST['harga'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="stok">Stok *</label>
            <input type="number" name="stok" id="stok" class="form-control" placeholder="Contoh : 10" value="<?= htmlspecialchars($_POST['stok'] ?? ''); ?>">
        </div>
        <div class="btn-group mt-2">
            <button type="submit" name="simpan" class="btn btn-primary">Simpan Paket</button>
            <a href="produk.php" class="btn btn-secondary">batal</a>
        </div>
    </form>
</div>

<?php
mysqli_close($koneksi);
include 'includes/footer.php';
?>