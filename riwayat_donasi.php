<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Riwayat & Tracking Donasi - SABUKU';

$sql = '
    SELECT d.*, s.nama_sekolah, s.lokasi AS lokasi_sekolah
    FROM donasi d
    LEFT JOIN sekolah_binaan s ON d.id_sekolah = s.id_sekolah
    ORDER BY d.id_donasi DESC
';
$daftarDonasi = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h2 class="section-title">Riwayat & Tracking Penyaluran Donasi</h2>
    <p class="section-subtitle">Transparansi daftar donasi masuk, sekolah penerima, nomor resi, dan status pengiriman.</p>

    <div style="text-align: right; margin-bottom: 20px;">
        <a href="form_donasi.php" class="btn-primary">+ Catat Donasi Baru</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Donatur</th>
                    <th>Buku & Jumlah</th>
                    <th>Sekolah Tujuan</th>
                    <th>Status & No. Resi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarDonasi)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">Belum ada data donasi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarDonasi as $index => $d): ?>
                        <?php
                        $statusClass = 'badge-menunggu';
                        if ($d['status_pengiriman'] === 'Dikirim') $statusClass = 'badge-dikirim';
                        if ($d['status_pengiriman'] === 'Diterima') $statusClass = 'badge-diterima';
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= e($d['nama_donatur']) ?></strong><br>
                                <small style="color: var(--text-muted);"><?= e($d['telepon']) ?></small>
                            </td>
                            <td>
                                <strong><?= e($d['judul_buku']) ?></strong><br>
                                <small><?= e($d['jenjang']) ?> • <?= (int) $d['jumlah'] ?> eks</small>
                            </td>
                            <td>
                                <?php if ($d['nama_sekolah']): ?>
                                    <strong><?= e($d['nama_sekolah']) ?></strong><br>
                                    <small style="color: var(--text-muted);"><?= e($d['lokasi_sekolah']) ?></small>
                                <?php else: ?>
                                    <span style="color: var(--text-muted);">Belum dialokasikan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-status <?= $statusClass ?>"><?= e($d['status_pengiriman']) ?></span><br>
                                <small>Resi: <?= $d['no_resi'] ? e($d['no_resi']) : '-' ?></small>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="edit_donasi.php?id=<?= (int) $d['id_donasi'] ?>" class="btn-edit btn-sm">Update</a>
                                    <form action="hapus_donasi.php" method="POST" class="form-delete" data-label="donasi dari '<?= e($d['nama_donatur']) ?>'">
                                        <input type="hidden" name="id_donasi" value="<?= (int) $d['id_donasi'] ?>">
                                        <button type="submit" class="btn-delete btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>