<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Sekolah Binaan - SABUKU';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = strtoupper(trim($_POST['kode_sekolah'] ?? ''));
    $nama = trim($_POST['nama_sekolah'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $kebutuhan = trim($_POST['kebutuhan'] ?? '');
    $target = (int) ($_POST['target_buku'] ?? 0);

    if ($kode === '' || $nama === '' || $lokasi === '' || $kebutuhan === '' || $target < 1) {
        $errors[] = 'Semua kolom sekolah binaan wajib diisi dengan benar.';
    } else {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO sekolah_binaan (kode_sekolah, nama_sekolah, lokasi, kebutuhan, target_buku, terkumpul)
                VALUES (:kode, :nama, :lokasi, :kebutuhan, :target, 0)
            ');
            $stmt->execute([
                ':kode' => $kode,
                ':nama' => $nama,
                ':lokasi' => $lokasi,
                ':kebutuhan' => $kebutuhan,
                ':target' => $target,
            ]);
            set_flash('success', 'Sekolah binaan baru berhasil ditambahkan.');
            header('Location: sekolah_binaan.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Kode sekolah sudah digunakan atau terjadi kesalahan penyimpanan.';
        }
    }
}

$daftarSekolah = $pdo->query('SELECT * FROM sekolah_binaan ORDER BY id_sekolah ASC')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h2 class="section-title">Sekolah yang Membutuhkan Donasi</h2>
    <p class="section-subtitle">Pantau progres kebutuhan buku di sekolah-sekolah pelosok (3T) binaan SABUKU.</p>

    <div style="text-align: right; margin-bottom: 20px;">
        <button type="button" id="btn-toggle-sekolah" class="btn-primary">+ Tambah Sekolah Binaan</button>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?= e($errors[0]) ?></div>
    <?php endif; ?>

    <div id="box-form-sekolah" class="form-container <?= empty($errors) ? 'hidden' : '' ?>" style="margin-bottom: 30px; max-width: 100%;">
        <h3 style="margin-bottom: 16px;">Tambah Data Sekolah Binaan</h3>
        <form method="POST" data-validate="true" novalidate>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kode_sekolah">Kode Sekolah</label>
                    <input type="text" id="kode_sekolah" name="kode_sekolah" data-required="true" placeholder="Contoh: SCH-05">
                </div>
                <div class="form-group">
                    <label for="nama_sekolah">Nama Sekolah</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" data-required="true" placeholder="Contoh: SDN 02 Kampung Laut">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" data-required="true" placeholder="Contoh: Cilacap, Jawa Tengah">
                </div>
                <div class="form-group">
                    <label for="target_buku">Target Kebutuhan (Eksemplar)</label>
                    <input type="number" id="target_buku" name="target_buku" min="1" data-required="true" value="100">
                </div>
            </div>
            <div class="form-group">
                <label for="kebutuhan">Detail Kebutuhan Buku</label>
                <input type="text" id="kebutuhan" name="kebutuhan" data-required="true" placeholder="Contoh: Buku Paket Matematika & IPA Kelas 5">
            </div>
            <button type="submit" class="btn-primary">Simpan Sekolah</button>
        </form>
    </div>

    <div class="list-sekolah" id="sekolah-container">
        <?php foreach ($daftarSekolah as $s): ?>
            <?php
            $target = max(1, (int) $s['target_buku']);
            $terkumpul = (int) $s['terkumpul'];
            $persentase = min(100, (int) round(($terkumpul / $target) * 100));
            ?>
            <div class="card-sekolah">
                <div class="info-sekolah">
                    <h3><?= e($s['nama_sekolah']) ?> <small style="color: var(--text-muted); font-weight: 600;">(<?= e($s['kode_sekolah']) ?>)</small></h3>
                    <p>Lokasi: <?= e($s['lokasi']) ?></p>
                    <p style="margin-top: 5px; font-size: 0.88rem;"><strong>Butuh:</strong> <?= e($s['kebutuhan']) ?></p>
                </div>
                <div class="progress-container">
                    <div class="progress-label">
                        <span>Terkumpul: <?= $terkumpul ?> / <?= $target ?></span>
                        <span><?= $persentase ?>%</span>
                    </div>
                    <div class="bar-bg">
                        <div class="bar-fill" data-target="<?= $persentase ?>"></div>
                    </div>
                    <div style="margin-top: 12px; text-align: right;">
                        <a href="form_donasi.php?sekolah=<?= (int) $s['id_sekolah'] ?>" class="btn-primary btn-sm">Donasi ke Sekolah Ini</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>