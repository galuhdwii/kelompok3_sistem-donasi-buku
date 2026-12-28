<?php
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('error', 'ID donasi tidak valid.');
    header('Location: riwayat_donasi.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM donasi WHERE id_donasi = :id');
$stmt->execute([':id' => $id]);
$donasi = $stmt->fetch();

if (!$donasi) {
    set_flash('error', 'Data donasi tidak ditemukan.');
    header('Location: riwayat_donasi.php');
    exit;
}

$daftarSekolah = $pdo->query('SELECT id_sekolah, nama_sekolah, lokasi FROM sekolah_binaan ORDER BY nama_sekolah ASC')->fetchAll();
$pageTitle = 'Update Donasi - SABUKU';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldSekolah = $donasi['id_sekolah'] ? (int) $donasi['id_sekolah'] : null;
    $oldJumlah = (int) $donasi['jumlah'];

    $newJumlah = (int) ($_POST['jumlah'] ?? 0);
    $newSekolah = !empty($_POST['id_sekolah']) ? (int) $_POST['id_sekolah'] : null;
    $statusPengiriman = $_POST['status_pengiriman'] ?? 'Menunggu Verifikasi';
    $noResi = trim($_POST['no_resi'] ?? '');

    if ($newJumlah < 1) $errors[] = 'Jumlah buku minimal 1 eksemplar.';
    if (!in_array($statusPengiriman, ['Menunggu Verifikasi', 'Dikirim', 'Diterima'], true)) {
        $errors[] = 'Status pengiriman tidak valid.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $update = $pdo->prepare('
                UPDATE donasi
                SET jumlah = :jumlah, id_sekolah = :id_sekolah,
                    status_pengiriman = :status, no_resi = :no_resi
                WHERE id_donasi = :id
            ');
            $update->execute([
                ':jumlah' => $newJumlah,
                ':id_sekolah' => $newSekolah,
                ':status' => $statusPengiriman,
                ':no_resi' => $noResi !== '' ? $noResi : null,
                ':id' => $id,
            ]);

            // Sinkronkan progres terkumpul pada sekolah binaan jika sekolah/jumlah berubah
            if ($oldSekolah) {
                $pdo->prepare('UPDATE sekolah_binaan SET terkumpul = GREATEST(0, terkumpul - :jml) WHERE id_sekolah = :id')
                    ->execute([':jml' => $oldJumlah, ':id' => $oldSekolah]);
            }
            if ($newSekolah) {
                $pdo->prepare('UPDATE sekolah_binaan SET terkumpul = terkumpul + :jml WHERE id_sekolah = :id')
                    ->execute([':jml' => $newJumlah, ':id' => $newSekolah]);
            }

            $pdo->commit();
            set_flash('success', 'Data donasi dan status pengiriman berhasil diperbarui.');
            header('Location: riwayat_donasi.php');
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errors[] = 'Gagal memperbarui data donasi.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 24px;">Update Tracking & Data Donasi</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error"><?= e($errors[0]) ?></div>
        <?php endif; ?>

        <p style="margin-bottom: 18px; color: var(--text-muted);">
            Donatur: <strong><?= e($donasi['nama_donatur']) ?></strong> | Buku: <strong><?= e($donasi['judul_buku']) ?></strong>
        </p>

        <form method="POST" data-validate="true" novalidate>
            <div class="form-group">
                <label for="jumlah">Jumlah Buku (Eksemplar)</label>
                <input type="number" id="jumlah" name="jumlah" min="1" data-required="true" value="<?= (int) $donasi['jumlah'] ?>">
            </div>

            <div class="form-group">
                <label for="id_sekolah">Sekolah Tujuan</label>
                <select id="id_sekolah" name="id_sekolah">
                    <option value="">-- Belum Dialokasikan --</option>
                    <?php foreach ($daftarSekolah as $s): ?>
                        <option value="<?= (int) $s['id_sekolah'] ?>" <?= (int) $donasi['id_sekolah'] === (int) $s['id_sekolah'] ? 'selected' : '' ?>>
                            <?= e($s['nama_sekolah']) ?> (<?= e($s['lokasi']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="status_pengiriman">Status Pengiriman</label>
                <select id="status_pengiriman" name="status_pengiriman">
                    <?php foreach (['Menunggu Verifikasi', 'Dikirim', 'Diterima'] as $st): ?>
                        <option value="<?= $st ?>" <?= $donasi['status_pengiriman'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="no_resi">Nomor Resi Pengiriman (Manual)</label>
                <input type="text" id="no_resi" name="no_resi" value="<?= e($donasi['no_resi']) ?>" placeholder="Contoh: JNE-CLCP-123456">
            </div>

            <div class="form-footer-actions">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="riwayat_donasi.php" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>