<?php
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('error', 'ID buku tidak valid.');
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM buku WHERE id_buku = :id');
$stmt->execute([':id' => $id]);
$buku = $stmt->fetch();

if (!$buku) {
    set_flash('error', 'Data buku tidak ditemukan.');
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Ubah Buku - SABUKU';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buku['judul'] = trim($_POST['judul'] ?? '');
    $buku['mapel'] = trim($_POST['mapel'] ?? '');
    $buku['jenjang'] = trim($_POST['jenjang'] ?? '');
    $buku['kurikulum'] = trim($_POST['kurikulum'] ?? 'Kurikulum Merdeka');
    $buku['kondisi'] = $_POST['kondisi'] ?? 'Baik';
    $buku['stok'] = (int) ($_POST['stok'] ?? 0);
    $buku['status'] = $_POST['status'] ?? 'Tersedia';
    $buku['gambar'] = trim($_POST['gambar'] ?? '');

    if ($buku['judul'] === '') $errors['judul'] = 'Judul buku wajib diisi.';
    if ($buku['mapel'] === '') $errors['mapel'] = 'Mata pelajaran wajib diisi.';
    if ($buku['jenjang'] === '') $errors['jenjang'] = 'Jenjang/kelas wajib diisi.';
    if ($buku['stok'] < 1) $errors['stok'] = 'Stok minimal 1 eksemplar.';

    if (empty($errors)) {
        $update = $pdo->prepare('
            UPDATE buku
            SET judul = :judul, mapel = :mapel, jenjang = :jenjang,
                kurikulum = :kurikulum, kondisi = :kondisi, stok = :stok,
                status = :status, gambar = :gambar
            WHERE id_buku = :id
        ');
        $update->execute([
            ':judul' => $buku['judul'],
            ':mapel' => $buku['mapel'],
            ':jenjang' => $buku['jenjang'],
            ':kurikulum' => $buku['kurikulum'],
            ':kondisi' => $buku['kondisi'],
            ':stok' => $buku['stok'],
            ':status' => $buku['status'],
            ':gambar' => $buku['gambar'] !== '' ? $buku['gambar'] : null,
            ':id' => $id,
        ]);

        set_flash('success', 'Data buku berhasil diperbarui.');
        header('Location: dashboard.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 24px;">Ubah Data Buku</h2>

        <form method="POST" data-validate="true" novalidate>
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" data-required="true" value="<?= e($buku['judul']) ?>">
                <?php if (isset($errors['judul'])): ?><span class="error-msg"><?= e($errors['judul']) ?></span><?php endif; ?>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="mapel">Mata Pelajaran</label>
                    <input type="text" id="mapel" name="mapel" data-required="true" value="<?= e($buku['mapel']) ?>">
                </div>
                <div class="form-group">
                    <label for="jenjang">Jenjang / Kelas</label>
                    <input type="text" id="jenjang" name="jenjang" data-required="true" value="<?= e($buku['jenjang']) ?>">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kurikulum">Kurikulum</label>
                    <select id="kurikulum" name="kurikulum">
                        <option value="Kurikulum Merdeka" <?= $buku['kurikulum'] === 'Kurikulum Merdeka' ? 'selected' : '' ?>>Kurikulum Merdeka</option>
                        <option value="Kurikulum 2013" <?= $buku['kurikulum'] === 'Kurikulum 2013' ? 'selected' : '' ?>>Kurikulum 2013</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="kondisi">Kondisi Buku</label>
                    <select id="kondisi" name="kondisi">
                        <option value="Sangat Baik" <?= $buku['kondisi'] === 'Sangat Baik' ? 'selected' : '' ?>>Sangat Baik</option>
                        <option value="Baik" <?= $buku['kondisi'] === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= $buku['kondisi'] === 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="stok">Jumlah Stok</label>
                    <input type="number" id="stok" name="stok" min="1" data-required="true" value="<?= (int) $buku['stok'] ?>">
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Tersedia" <?= $buku['status'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Didonasikan" <?= $buku['status'] === 'Didonasikan' ? 'selected' : '' ?>>Didonasikan</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">URL Gambar Sampul (Opsional)</label>
                <input type="url" id="gambar" name="gambar" value="<?= e($buku['gambar']) ?>">
            </div>

            <div class="form-footer-actions">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="dashboard.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>