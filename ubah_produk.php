<?php
require_once 'koneksi.php';
require_once 'includes/functions.php';
cek_login();

$id_raw = isset($_GET['id']) ? trim($_GET['id']) : (isset($_POST['id_produk']) ? trim($_POST['id_produk']) : '');
if ($id_raw === '' || !ctype_digit($id_raw)) {
    header("Location: produk.php?status=id_tidak_valid");
    exit;
}

$id_produk = (int) $id_raw;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['ubah'])) {
    $kode_paket = isset($_POST['kode_paket']) ? trim($_POST['kode_paket']) : '';
    $nama_buket = isset($_POST['nama_buket']) ? trim($_POST['nama_buket']) : '';
    $harga_raw = isset($_POST['harga_raw']) ? trim($_POST['harga_raw']) : '';
    $stok_raw = isset($_POST['stok_raw']) ? trim($_POST['stok_raw']) : '';
    $foto_lama = isset($_POST['foto_lama']) ? ($_POST['foto_lama']) : 'no-image.svg';

    if (empty($kode_paket)) {
        $errors[] = "Kode paket tidak boleh kosong.";
    }
    if (empty($nama_buket)) {
        $errors[] = "Nama buket tidak boleh kosong.";
    }
    if ($harga_raw === "" || !ctype_digit($harga_raw) || (int) $harga_raw <= 0) {
        $errors[] = "Harga harus berupa angka lebih dari 0.";
    }
    if ($stok_raw === "" || !ctype_digit($harga_raw)) {
        $errors[] = "Stok harus berupa angka (minimal 0).";
    }

    if (empty($errors)) {
        $harga = (int) $harga_raw;
        $stok = (int) $stok_raw;
        $nama_foto = $foto_lama;

        if (empty($_FILES['foto']['name'])) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXENTENSION);
            $nama_foto = time() . '_' . preg_replace('/[^a-zA-Z0-9]/','', $kode_paket) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], "images/" . $nama_foto);

            if ($foto_lama !== 'no-image.svg' && file_exists ("images/" . $foto_lama)) {
                unlink("images/" . $foto_lama);
            }
        }

        $sql = "UPDATE produk SET kode_paket = ?, nama_buket = ?, harga = ?, stok = ?, foto = ? WHERE id_produk = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssiisi", $kode_paket, $nama_buket, $harga, $stok, $nama_foto, $id_produk);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: produk.php?status=ubah_sukses");
            exit;
        }
    }
}

$stmt_get = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt_get, "i", $id_produk);
mysqli_stmt_execute($stmt_get);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));
mysqli_stmt_close($stmt_get);

if (!$produk) {
    mysqli_close($koneksi);
    header("Location: produk.php?status=tidak_ditemukan");
    exit;
}

include 'includes/header.php';
?>

<div class="card card-md">
    <h2>Ubah Data Paket Buket</h2>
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

    <form action="ubah_produk.php" method="POST" enctype="multipart/form-data" id="formProduk">
        <input type="hidden" name="id_produk" value="<?= (int) $produk['id_produk']; ?>">

        <div class="form-group">
            <label for="kode_paket">Kode Paket *</label>
            <input type="text" name="kode_paket" id="kode_paket" class="form-control" value="<?= htmlspecialchars($produk['kode_paket']); ?>">
        </div>
        <div class="form-group">
            <label for="nama_buket">Nama Buket *</label>
            <input type="text" name="nama_buket" id="nama_buket" class="form-control" value="<?= htmlspecialchars($produk['nama_buket']); ?>">
        </div>
        <div class="form-group">
            <label for="harga">Harga (Rp) *</label>
            <input type="number" name="harga" id="harga" class="form-control" value="<?= (int)$produk['harga']; ?>">
        </div>
        <div class="form-group">
            <label for="stok">Stok *</label>
            <input type="number" name="stok" id="stok" class="form-control" value="<?= (int)$produk['stok']; ?>">
        </div>
        <div class="btn-group" mt-2>
            <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
            <a href="produk.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php
mysqli_close($koneksi);
include 'includes/footer.php';
?>