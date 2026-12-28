<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id_buku', FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM buku WHERE id_buku = :id');
        $stmt->execute([':id' => $id]);
        set_flash('success', 'Data buku berhasil dihapus.');
    } else {
        set_flash('error', 'ID buku tidak valid.');
    }
}

header('Location: dashboard.php');
exit;