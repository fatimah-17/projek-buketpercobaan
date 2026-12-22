<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buket Bunga AFN - Fresh Flower Bouquet</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <header class="navbar no-print">
        <a href="index.php" class="brand">Buket Bunga AFN</a>
        <nav class="nav-links">
            <a href="index.php">Katalog</a>
            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="produk.php">Kelola Produk</a>
                <a href="laporan.php">Laporan</a>
                <form action="logout.php" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-sm">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">