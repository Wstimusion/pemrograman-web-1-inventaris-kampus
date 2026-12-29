<?php

require __DIR__ . '/../config/db.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    header('Location: /index.php');
    exit;
}

$kategoriList = $pdo->query('SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori')->fetchAll();
$validKategoriIds = array_map(static fn($k) => (int) $k['id_kategori'], $kategoriList);

$stmt = $pdo->prepare('SELECT * FROM barang WHERE id_barang = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$barang = $stmt->fetch();

if (!$barang) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Data barang tidak ditemukan.'];
    header('Location: /index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $barang['kode_barang'] = strtoupper(trim($_POST['kode_barang'] ?? ''));
    $barang['nama_barang'] = trim($_POST['nama_barang'] ?? '');
    $barang['id_kategori'] = (int) ($_POST['id_kategori'] ?? 0);
    $stokVal               = filter_var($_POST['stok'] ?? '', FILTER_VALIDATE_INT);
    $barang['kondisi']     = $_POST['kondisi'] ?? '';
    $barang['lokasi']      = trim($_POST['lokasi'] ?? '');

    $allowedKondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

    if ($barang['kode_barang'] === '' || !preg_match('/^[A-Z0-9_-]{2,20}$/', $barang['kode_barang'])) {
        $errors[] = 'Kode barang tidak valid.';
    }
    if ($barang['nama_barang'] === '' || mb_strlen($barang['nama_barang']) > 120) {
        $errors[] = 'Nama barang wajib diisi.';
    }
    if (!in_array($barang['id_kategori'], $validKategoriIds, true)) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if ($stokVal === false || $stokVal < 0) {
        $errors[] = 'Stok harus berupa angka bulat >= 0.';
    } else {
        $barang['stok'] = (int) $stokVal;
    }
    if (!in_array($barang['kondisi'], $allowedKondisi, true)) {
        $errors[] = 'Kondisi tidak valid.';
    }
    if ($barang['lokasi'] === '' || mb_strlen($barang['lokasi']) > 80) {
        $errors[] = 'Lokasi wajib diisi.';
    }

    if (empty($errors)) {
        try {
            $upd = $pdo->prepare(
                'UPDATE barang
                 SET kode_barang = :kode, nama_barang = :nama, id_kategori = :kat,
                     stok = :stok, kondisi = :kondisi, lokasi = :lokasi
                 WHERE id_barang = :id'
            );
            $upd->execute([
                ':kode'    => $barang['kode_barang'],
                ':nama'    => $barang['nama_barang'],
                ':kat'     => $barang['id_kategori'],
                ':stok'    => $barang['stok'],
                ':kondisi' => $barang['kondisi'],
                ':lokasi'  => $barang['lokasi'],
                ':id'      => $id,
            ]);

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Data barang diperbarui.'];
            header('Location: /index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Kode barang sudah dipakai data lain.';
            } else {
                $errors[] = 'Gagal memperbarui data barang.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Barang - Inventaris Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-page: #edf2f4;
      --teal: #0f766e;
      --teal-dark: #115e59;
      --badge-bg: #e6f2ef;
      --badge-text: #2d6a5e;
    }

    body {
      background: var(--bg-page);
      color: #1f2937;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    .topbar {
      background: var(--teal);
      color: #fff;
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    .topbar .btn-outline-light {
      border-color: rgba(255, 255, 255, 0.45);
    }

    .btn-teal {
      background: var(--teal);
      border-color: var(--teal);
      color: #fff;
    }

    .btn-teal:hover,
    .btn-teal:focus {
      background: var(--teal-dark);
      border-color: var(--teal-dark);
      color: #fff;
    }

    .panel {
      background: #fff;
      border: 1px solid #dde5e8;
      border-radius: 10px;
    }

    .form-label {
      font-size: 0.875rem;
      font-weight: 600;
      color: #374151;
    }

    .form-control,
    .form-select {
      border-color: #d1d5db;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
    }
  </style>
</head>
<body>
  <header class="topbar py-3 mb-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width: 720px;">
      <div>
        <div class="fw-bold fs-5 lh-1">Inventaris Kampus</div>
        <div class="small text-white-50 mt-1">Edit Data Barang</div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="/index.php" class="btn btn-outline-light btn-sm">Kembali</a>
      </div>
    </div>
  </header>

  <main class="container pb-5" style="max-width: 720px;">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger py-2 small" role="alert">
        <ul class="mb-0 ps-3">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="panel p-4">
      <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="mb-3">
          <label class="form-label" for="kode_barang">Kode Barang</label>
          <input
            type="text"
            id="kode_barang"
            name="kode_barang"
            class="form-control"
            value="<?= e($barang['kode_barang'] ?? '') ?>"
            required
          >
        </div>

        <div class="mb-3">
          <label class="form-label" for="nama_barang">Nama Barang</label>
          <input
            type="text"
            id="nama_barang"
            name="nama_barang"
            class="form-control"
            value="<?= e($barang['nama_barang'] ?? '') ?>"
            required
          >
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label" for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" class="form-select" required>
              <?php foreach ($kategoriList as $k): ?>
                <option
                  value="<?= (int) $k['id_kategori'] ?>"
                  <?= (int) ($barang['id_kategori'] ?? 0) === (int) $k['id_kategori'] ? 'selected' : '' ?>
                >
                  <?= e($k['nama_kategori']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="stok">Stok</label>
            <input
              type="number"
              id="stok"
              name="stok"
              min="0"
              class="form-control"
              value="<?= (int) ($barang['stok'] ?? 0) ?>"
              required
            >
          </div>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label" for="kondisi">Kondisi</label>
            <select id="kondisi" name="kondisi" class="form-select">
              <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kond): ?>
                <option
                  value="<?= e($kond) ?>"
                  <?= ($barang['kondisi'] ?? 'Baik') === $kond ? 'selected' : '' ?>
                >
                  <?= e($kond) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="lokasi">Lokasi</label>
            <input
              type="text"
              id="lokasi"
              name="lokasi"
              class="form-control"
              value="<?= e($barang['lokasi'] ?? '') ?>"
              required
            >
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
          <a href="/index.php" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-teal">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>