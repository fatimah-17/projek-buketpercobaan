<?php
require_once 'includes/functions.php';
if (isset($_SESSION['id_admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error  = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);
$status = isset($_GET["status"]) ? $_GET["status"] : "";

include 'includes/header.php';
?>

<div class="login-wrapper">
    <div class="card">
        <div class="header-title">
            <h1>Login Admin</h1>
            <p>Buket Bunga AFN</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php elseif ($status === "logout"): ?>
            <div class="alert alert-success">Anda berhasil logout.</div>
        <?php elseif ($status === "harus_login"): ?>
            <div class="alert alert-danger">Silakan login terlebih dahulu.</div>
        <?php endif; ?>

        <form action="authentication.php" method="POST" onsubmit="return validasiLogin()">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" maxlength="50" autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" maxlength="100">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>