<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'SABUKU - Beranda';

$totalSekolah = (int) $pdo->query('SELECT COUNT(*) FROM sekolah_binaan')->fetchColumn();
$totalTersalurkan = (int) $pdo->query('SELECT COALESCE(SUM(terkumpul), 0) FROM sekolah_binaan')->fetchColumn();
$totalBukuTersedia = (int) $pdo->query("SELECT COALESCE(SUM(stok), 0) FROM buku WHERE status = 'Tersedia'")->fetchColumn();

$bukuTerbaru = $pdo->query('SELECT * FROM buku ORDER BY id_buku DESC LIMIT 3')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>Mari berdonasi buku.</h1>
        <p>SABUKU (Sahabat Donasi Buku) memfasilitasi penyaluran buku paket dan LKS kurikulum resmi bekas layak pakai secara transparan ke sekolah pelosok (3T).</p>
        <a href="form_donasi.php" class="btn-primary">Donasi Sekarang</a>
    </div>
</section>

<div class="container">
    <h2 class="section-title">Dampak Donasi Saat Ini</h2>
    <p class="section-subtitle">Data ringkasan langsung terhubung dengan basis data penyaluran SABUKU.</p>

    <div class="grid-buku" style="text-align: center; margin-bottom: 50px;">
        <div class="card-buku" style="padding: 30px;">
            <h3 style="font-size: 2.2rem; color: #827717; margin-bottom: 10px;"><?= $totalSekolah ?></h3>
            <p>Sekolah Binaan Pelosok (3T)</p>
        </div>
        <div class="card-buku" style="padding: 30px;">
            <h3 style="font-size: 2.2rem; color: #827717; margin-bottom: 10px;"><?= number_format($totalTersalurkan) ?>+</h3>
            <p>Eksemplar Buku Tersalurkan</p>
        </div>
        <div class="card-buku" style="padding: 30px;">
            <h3 style="font-size: 2.2rem; color: #827717; margin-bottom: 10px;"><?= number_format($totalBukuTersedia) ?></h3>
            <p>Stok Buku Siap Disalurkan</p>
        </div>
    </div>

    <h2 class="section-title">Buku Terbaru di Katalog</h2>
    <p class="section-subtitle">Beberapa buku kurikulum layak pakai yang baru saja didaftarkan.</p>

    <div class="grid-buku">
        <?php foreach ($bukuTerbaru as $b): ?>
            <?php
            $badgeClass = $b['status'] === 'Tersedia' ? 'badge-tersedia' : 'badge-donasi';
            $img = !empty($b['gambar']) ? $b['gambar'] : 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=400&auto=format&fit=crop';
            ?>
            <div class="card-buku">
                <img src="<?= e($img) ?>" alt="<?= e($b['judul']) ?>" class="buku-img">
                <div class="card-body">
                    <span class="badge-status <?= $badgeClass ?>"><?= e($b['status']) ?></span>
                    <h3><?= e($b['judul']) ?></h3>
                    <p class="mapel"><?= e($b['mapel']) ?> • <?= e($b['kurikulum']) ?></p>
                    <p class="meta-buku"><strong><?= e($b['jenjang']) ?></strong> | Stok: <?= (int) $b['stok'] ?> eks</p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>