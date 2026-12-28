<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'SABUKU - Sahabat Donasi Buku';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo"><span>SABUKU.</span></a>
    <nav class="menu">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="dashboard.php" class="<?= in_array($currentPage, ['dashboard.php', 'tambah_buku.php', 'edit_buku.php'], true) ? 'active' : '' ?>">Katalog Buku</a>
        <a href="sekolah_binaan.php" class="<?= $currentPage === 'sekolah_binaan.php' ? 'active' : '' ?>">Sekolah Binaan</a>
        <a href="form_donasi.php" class="<?= $currentPage === 'form_donasi.php' ? 'active' : '' ?>">Mulai Donasi</a>
        <a href="riwayat_donasi.php" class="<?= in_array($currentPage, ['riwayat_donasi.php', 'edit_donasi.php'], true) ? 'active' : '' ?>">Riwayat Donasi</a>
    </nav>
</header>

<?php if ($flash): ?>
    <div class="container flash-wrapper">
        <div class="alert alert-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    </div>
<?php endif; ?>