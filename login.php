<?php
require_once 'includes/functions.php';

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

$error = $_GET['error'] ?? '';
include 'includes/header.php';
?>

<div class="card card-md">
    <h2>Login Pengelola AFN</h2>
    <p class="text-muted mb-2">Masuk sebagai <strong>Owner</strong> atau <strong>Admin</strong>.</p>

    <?php if ($error === 'kosong'): ?>
        <div class="alert alert-danger">Username dan Password wajib diisi!</div>
    <?php elseif ($error === 'gagal'): ?>
        <div class="alert alert-danger">Username atau Password salah!</div>
    <?php endif; ?>

    <form action="authentication.php" method="POST" id="formLogin">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password">
        </div>
        <button type="submit" name="login" class="btn btn-primary w-full">Login</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>