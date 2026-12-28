<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Form Donasi - SABUKU';
$daftarSekolah = $pdo->query('SELECT id_sekolah, nama_sekolah, lokasi FROM sekolah_binaan ORDER BY nama_sekolah ASC')->fetchAll();

$errors = [];
$old = [
    'nama_donatur' => '',
    'telepon' => '',
    'alamat' => '',
    'judul_buku' => '',
    'mapel' => '',
    'jenjang' => 'SD / Kelas 5',
    'jumlah' => 1,
    'id_sekolah' => filter_input(INPUT_GET, 'sekolah', FILTER_VALIDATE_INT) ?: '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama_donatur'] = trim($_POST['nama_donatur'] ?? '');
    $old['telepon'] = trim($_POST['telepon'] ?? '');
    $old['alamat'] = trim($_POST['alamat'] ?? '');
    $old['judul_buku'] = trim($_POST['judul_buku'] ?? '');
    $old['mapel'] = trim($_POST['mapel'] ?? '');
    $old['jenjang'] = trim($_POST['jenjang'] ?? '');
    $old['jumlah'] = (int) ($_POST['jumlah'] ?? 0);
    $old['id_sekolah'] = !empty($_POST['id_sekolah']) ? (int) $_POST['id_sekolah'] : null;

    if ($old['nama_donatur'] === '') $errors['nama_donatur'] = 'Nama donatur wajib diisi.';
    if (!preg_match('/^[0-9+\-\s]{9,18}$/', $old['telepon'])) $errors['telepon'] = 'Nomor WhatsApp tidak valid.';
    if ($old['alamat'] === '') $errors['alamat'] = 'Alamat domisili wajib diisi.';
    if ($old['judul_buku'] === '') $errors['judul_buku'] = 'Judul buku wajib diisi.';
    if ($old['mapel'] === '') $errors['mapel'] = 'Mata pelajaran wajib diisi.';
    if ($old['jumlah'] < 1) $errors['jumlah'] = 'Jumlah buku minimal 1 eksemplar.';

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Simpan ke tabel donasi
            $stmtDonasi = $pdo->prepare('
                INSERT INTO donasi (nama_donatur, telepon, alamat, judul_buku, mapel, jenjang, jumlah, id_sekolah)
                VALUES (:nama, :telepon, :alamat, :judul, :mapel, :jenjang, :jumlah, :id_sekolah)
            ');
            $stmtDonasi->execute([
                ':nama' => $old['nama_donatur'],
                ':telepon' => $old['telepon'],
                ':alamat' => $old['alamat'],
                ':judul' => $old['judul_buku'],
                ':mapel' => $old['mapel'],
                ':jenjang' => $old['jenjang'],
                ':jumlah' => $old['jumlah'],
                ':id_sekolah' => $old['id_sekolah'],
            ]);

            // 2. Tambahkan ke katalog buku
            $statusBuku = $old['id_sekolah'] ? 'Didonasikan' : 'Tersedia';
            $stmtBuku = $pdo->prepare('
                INSERT INTO buku (judul, mapel, jenjang, kurikulum, kondisi, stok, status)
                VALUES (:judul, :mapel, :jenjang, :kurikulum, :kondisi, :stok, :status)
            ');
            $stmtBuku->execute([
                ':judul' => $old['judul_buku'],
                ':mapel' => $old['mapel'],
                ':jenjang' => $old['jenjang'],
                ':kurikulum' => 'Kurikulum Merdeka',
                ':kondisi' => 'Baik',
                ':stok' => $old['jumlah'],
                ':status' => $statusBuku,
            ]);

            // 3. Jika memilih sekolah tujuan, tambah progres terkumpul
            if ($old['id_sekolah']) {
                $stmtSekolah = $pdo->prepare('
                    UPDATE sekolah_binaan
                    SET terkumpul = terkumpul + :jumlah
                    WHERE id_sekolah = :id_sekolah
                ');
                $stmtSekolah->execute([
                    ':jumlah' => $old['jumlah'],
                    ':id_sekolah' => $old['id_sekolah'],
                ]);
            }

            $pdo->commit();

            set_flash('success', 'Terima kasih, ' . $old['nama_donatur'] . '! Donasi buku berhasil dicatat dan tercatat pada riwayat penyaluran.');
            header('Location: riwayat_donasi.php');
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errors['umum'] = 'Terjadi kesalahan saat menyimpan donasi.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 26px;">Formulir Donasi Buku</h2>

        <?php if (isset($errors['umum'])): ?>
            <div class="alert alert-error"><?= e($errors['umum']) ?></div>
        <?php endif; ?>

        <form method="POST" id="form-donasi" data-validate="true" novalidate>
            <div class="form-group">
                <label for="nama_donatur">Nama Lengkap Donatur</label>
                <input type="text" id="nama_donatur" name="nama_donatur" data-required="true" value="<?= e($old['nama_donatur']) ?>" placeholder="Masukkan nama Anda">
                <?php if (isset($errors['nama_donatur'])): ?><span class="error-msg"><?= e($errors['nama_donatur']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="telepon">Nomor WhatsApp</label>
                <input type="tel" id="telepon" name="telepon" data-required="true" value="<?= e($old['telepon']) ?>" placeholder="081234567890">
                <?php if (isset($errors['telepon'])): ?><span class="error-msg"><?= e($errors['telepon']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap (Domisili)</label>
                <textarea id="alamat" name="alamat" rows="3" data-required="true" placeholder="Contoh: Jl. Merdeka No. 1, Cilacap"><?= e($old['alamat']) ?></textarea>
                <?php if (isset($errors['alamat'])): ?><span class="error-msg"><?= e($errors['alamat']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="judul_buku">Judul Buku yang Didonasikan</label>
                <input type="text" id="judul_buku" name="judul_buku" data-required="true" value="<?= e($old['judul_buku']) ?>" placeholder="Contoh: Buku Paket Matematika Kelas 5">
                <?php if (isset($errors['judul_buku'])): ?><span class="error-msg"><?= e($errors['judul_buku']) ?></span><?php endif; ?>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="mapel">Mata Pelajaran</label>
                    <input type="text" id="mapel" name="mapel" data-required="true" value="<?= e($old['mapel']) ?>" placeholder="Contoh: Matematika">
                    <?php if (isset($errors['mapel'])): ?><span class="error-msg"><?= e($errors['mapel']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="jenjang">Jenjang / Kelas</label>
                    <input type="text" id="jenjang" name="jenjang" data-required="true" value="<?= e($old['jenjang']) ?>" placeholder="Contoh: SD / Kelas 5">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jumlah">Jumlah Buku</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" data-required="true" value="<?= (int) $old['jumlah'] ?>">
                    <?php if (isset($errors['jumlah'])): ?><span class="error-msg"><?= e($errors['jumlah']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="id_sekolah">Sekolah Tujuan (Opsional)</label>
                    <select id="id_sekolah" name="id_sekolah">
                        <option value="">-- Dialokasikan oleh Admin SABUKU --</option>
                        <?php foreach ($daftarSekolah as $s): ?>
                            <option value="<?= (int) $s['id_sekolah'] ?>" <?= (string) $old['id_sekolah'] === (string) $s['id_sekolah'] ? 'selected' : '' ?>>
                                <?= e($s['nama_sekolah']) ?> (<?= e($s['lokasi']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;">Kirim Donasi</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>