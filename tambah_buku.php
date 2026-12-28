<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Tambah Buku - SABUKU';
$errors = [];
$old = [
    'judul' => '',
    'mapel' => '',
    'jenjang' => '',
    'kurikulum' => 'Kurikulum Merdeka',
    'kondisi' => 'Baik',
    'stok' => 1,
    'status' => 'Tersedia',
    'gambar' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['judul'] = trim($_POST['judul'] ?? '');
    $old['mapel'] = trim($_POST['mapel'] ?? '');
    $old['jenjang'] = trim($_POST['jenjang'] ?? '');
    $old['kurikulum'] = trim($_POST['kurikulum'] ?? 'Kurikulum Merdeka');
    $old['kondisi'] = $_POST['kondisi'] ?? 'Baik';
    $old['stok'] = (int) ($_POST['stok'] ?? 0);
    $old['status'] = $_POST['status'] ?? 'Tersedia';
    $old['gambar'] = trim($_POST['gambar'] ?? '');

    if ($old['judul'] === '') $errors['judul'] = 'Judul buku wajib diisi.';
    if ($old['mapel'] === '') $errors['mapel'] = 'Mata pelajaran wajib diisi.';
    if ($old['jenjang'] === '') $errors['jenjang'] = 'Jenjang/kelas wajib diisi.';
    if ($old['stok'] < 1) $errors['stok'] = 'Stok minimal 1 eksemplar.';
    if (!in_array($old['kondisi'], ['Sangat Baik', 'Baik', 'Cukup'], true)) $errors['kondisi'] = 'Kondisi tidak valid.';
    if (!in_array($old['status'], ['Tersedia', 'Didonasikan'], true)) $errors['status'] = 'Status tidak valid.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO buku (judul, mapel, jenjang, kurikulum, kondisi, stok, status, gambar)
            VALUES (:judul, :mapel, :jenjang, :kurikulum, :kondisi, :stok, :status, :gambar)
        ');
        $stmt->execute([
            ':judul' => $old['judul'],
            ':mapel' => $old['mapel'],
            ':jenjang' => $old['jenjang'],
            ':kurikulum' => $old['kurikulum'],
            ':kondisi' => $old['kondisi'],
            ':stok' => $old['stok'],
            ':status' => $old['status'],
            ':gambar' => $old['gambar'] !== '' ? $old['gambar'] : null,
        ]);

        set_flash('success', 'Data buku berhasil ditambahkan ke katalog.');
        header('Location: dashboard.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 24px;">Tambah Data Buku Katalog</h2>

        <form method="POST" data-validate="true" novalidate>
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" data-required="true" value="<?= e($old['judul']) ?>" placeholder="Contoh: Matematika Kelas 7">
                <?php if (isset($errors['judul'])): ?><span class="error-msg"><?= e($errors['judul']) ?></span><?php endif; ?>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="mapel">Mata Pelajaran</label>
                    <input type="text" id="mapel" name="mapel" data-required="true" value="<?= e($old['mapel']) ?>" placeholder="Contoh: Matematika">
                    <?php if (isset($errors['mapel'])): ?><span class="error-msg"><?= e($errors['mapel']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="jenjang">Jenjang / Kelas</label>
                    <input type="text" id="jenjang" name="jenjang" data-required="true" value="<?= e($old['jenjang']) ?>" placeholder="Contoh: SMP / Kelas 7">
                    <?php if (isset($errors['jenjang'])): ?><span class="error-msg"><?= e($errors['jenjang']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kurikulum">Kurikulum</label>
                    <select id="kurikulum" name="kurikulum">
                        <option value="Kurikulum Merdeka" <?= $old['kurikulum'] === 'Kurikulum Merdeka' ? 'selected' : '' ?>>Kurikulum Merdeka</option>
                        <option value="Kurikulum 2013" <?= $old['kurikulum'] === 'Kurikulum 2013' ? 'selected' : '' ?>>Kurikulum 2013</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="kondisi">Kondisi Buku</label>
                    <select id="kondisi" name="kondisi">
                        <option value="Sangat Baik" <?= $old['kondisi'] === 'Sangat Baik' ? 'selected' : '' ?>>Sangat Baik</option>
                        <option value="Baik" <?= $old['kondisi'] === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= $old['kondisi'] === 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="stok">Jumlah Stok (Eksemplar)</label>
                    <input type="number" id="stok" name="stok" min="1" data-required="true" value="<?= (int) $old['stok'] ?>">
                    <?php if (isset($errors['stok'])): ?><span class="error-msg"><?= e($errors['stok']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Tersedia" <?= $old['status'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Didonasikan" <?= $old['status'] === 'Didonasikan' ? 'selected' : '' ?>>Didonasikan</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">URL Gambar Sampul (Opsional)</label>
                <input type="url" id="gambar" name="gambar" value="<?= e($old['gambar']) ?>" placeholder="https://...">
            </div>

            <div class="form-footer-actions">
                <button type="submit" class="btn-primary">Simpan Buku</button>
                <a href="dashboard.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>