<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_donasi', FILTER_VALIDATE_INT);

    if ($id) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('SELECT id_sekolah, jumlah FROM donasi WHERE id_donasi = :id');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();

            if ($row) {
                $pdo->prepare('DELETE FROM donasi WHERE id_donasi = :id')->execute([':id' => $id]);

                if (!empty($row['id_sekolah'])) {
                    $pdo->prepare('
                        UPDATE sekolah_binaan
                        SET terkumpul = GREATEST(0, terkumpul - :jumlah)
                        WHERE id_sekolah = :id_sekolah
                    ')->execute([
                        ':jumlah' => (int) $row['jumlah'],
                        ':id_sekolah' => (int) $row['id_sekolah'],
                    ]);
                }
            }

            $pdo->commit();
            set_flash('success', 'Data donasi berhasil dihapus.');
        } catch (Throwable $e) {
            $pdo->rollBack();
            set_flash('error', 'Gagal menghapus data donasi.');
        }
    }
}

header('Location: riwayat_donasi.php');
exit;