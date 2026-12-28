<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Katalog Buku - SABUKU';
$daftarBuku = $pdo->query('SELECT * FROM buku ORDER BY id_buku DESC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h2 class="section-title">Katalog Buku Donasi</h2>
    <p class="section-subtitle">Kelola data buku paket dan LKS kurikulum resmi yang tersedia maupun telah didonasikan.</p>

    <div class="toolbar">
        <div class="toolbar-filters">
            <input type="text" id="search-buku" placeholder="Cari judul buku atau mata pelajaran...">
            <select id="filter-jenjang">
                <option value="">Semua Jenjang</option>
                <option value="sd">SD</option>
                <option value="smp">SMP</option>
                <option value="sma">SMA</option>
                <option value="smk">SMK</option>
            </select>
            <select id="filter-status">
                <option value="">Semua Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="didonasikan">Didonasikan</option>
            </select>
        </div>
        <a href="tambah_buku.php" class="btn-primary">+ Tambah Buku</a>
    </div>

    <div class="grid-buku" id="katalog-container">
        <?php foreach ($daftarBuku as $buku): ?>
            <?php
            $badgeClass = $buku['status'] === 'Tersedia' ? 'badge-tersedia' : 'badge-donasi';
            $img = !empty($buku['gambar']) ? $buku['gambar'] : 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=400&auto=format&fit=crop';
            ?>
            <div class="card-buku"
                 data-judul="<?= e(strtolower($buku['judul'])) ?>"
                 data-mapel="<?= e(strtolower($buku['mapel'])) ?>"
                 data-jenjang="<?= e(strtolower($buku['jenjang'])) ?>"
                 data-status="<?= e(strtolower($buku['status'])) ?>">
                <img src="<?= e($img) ?>" alt="<?= e($buku['judul']) ?>" class="buku-img">
                <div class="card-body">
                    <span class="badge-status <?= $badgeClass ?>"><?= e($buku['status']) ?></span>
                    <h3><?= e($buku['judul']) ?></h3>
                    <p class="mapel"><?= e($buku['mapel']) ?> • <?= e($buku['kurikulum']) ?></p>
                    <p class="meta-buku">
                        <strong><?= e($buku['jenjang']) ?></strong><br>
                        Kondisi: <?= e($buku['kondisi']) ?> | Stok: <?= (int) $buku['stok'] ?> eks
                    </p>
                    <div class="card-actions">
                        <a href="edit_buku.php?id=<?= (int) $buku['id_buku'] ?>" class="btn-edit btn-sm">Ubah</a>
                        <form action="hapus_buku.php" method="POST" class="form-delete" data-label="buku '<?= e($buku['judul']) ?>'">
                            <input type="hidden" name="id_buku" value="<?= (int) $buku['id_buku'] ?>">
                            <button type="submit" class="btn-delete btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <p id="empty-katalog" class="<?= count($daftarBuku) > 0 ? 'hidden' : '' ?>" style="text-align: center; margin-top: 30px; color: var(--text-muted);">
        Buku tidak ditemukan.
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>