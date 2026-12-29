<?php

require __DIR__ . '/../config/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id_barang', FILTER_VALIDATE_INT);
if ($id && $id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM barang WHERE id_barang = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Barang berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Data barang tidak ditemukan atau sudah dihapus.'];
        }
    } catch (PDOException $e) {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Barang tidak dapat dihapus karena masih terkait data lain.'];
    }
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ID barang tidak valid.'];
}

header('Location: /index.php');
exit;