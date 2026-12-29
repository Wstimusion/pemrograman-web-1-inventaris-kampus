<?php
// Halaman utama daftar barang (terproteksi status login)
require __DIR__ . '/config/db.php';
require_login();

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $stmt = $pdo->prepare(
        'SELECT b.id_barang, b.kode_barang, b.nama_barang, k.nama_kategori,
                b.stok, b.kondisi, b.lokasi, b.updated_at
         FROM barang b
         JOIN kategori k ON b.id_kategori = k.id_kategori
         WHERE b.kode_barang LIKE :q1
            OR b.nama_barang LIKE :q2
            OR k.nama_kategori LIKE :q3
            OR b.lokasi LIKE :q4
         ORDER BY b.kode_barang ASC'
    );
    $like = '%' . $keyword . '%';
    $stmt->execute([
        ':q1' => $like,
        ':q2' => $like,
        ':q3' => $like,
        ':q4' => $like,
    ]);
} else {
    $stmt = $pdo->query(
        'SELECT b.id_barang, b.kode_barang, b.nama_barang, k.nama_kategori,
                b.stok, b.kondisi, b.lokasi, b.updated_at
         FROM barang b
         JOIN kategori k ON b.id_kategori = k.id_kategori
         ORDER BY b.kode_barang ASC'
    );
}

$barangList = $stmt->fetchAll();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang - Inventaris Kampus</title>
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

    .badge-kat {
      background: var(--badge-bg);
      color: var(--badge-text);
      font-weight: 600;
    }

    .table thead th {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #4b5563;
      background: #f8fafc;
      white-space: nowrap;
    }
  </style>
</head>
<body>
  <header class="topbar py-3 mb-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <div class="fw-bold fs-5 lh-1">Inventaris Kampus</div>
        <div class="small text-white-50 mt-1">
          Halo, <strong class="text-white"><?= e($_SESSION['nama_lengkap'] ?? '') ?></strong>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="/barang/create.php" class="btn btn-light btn-sm fw-semibold text-dark">+ Tambah Barang</a>
        <a href="/auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container pb-5">
    <?php if (!empty($flash)): ?>
      <?php
        $flashMessage = is_array($flash) ? (string) ($flash['message'] ?? '') : (string) $flash;
        $flashType    = is_array($flash) ? (string) ($flash['type'] ?? 'info') : 'info';
        $flashClass   = in_array($flashType, ['success', 'warning', 'info', 'danger'], true)
            ? 'alert-' . $flashType
            : 'alert-info';
      ?>
      <div class="alert <?= htmlspecialchars($flashClass, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show py-2 small" role="alert">
        <?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <form method="get" class="row g-2 mb-3">
      <div class="col-sm-9 col-md-10">
        <input
          type="text"
          name="q"
          class="form-control bg-white"
          placeholder="Cari kode, nama barang, kategori, atau lokasi..."
          value="<?= e($keyword) ?>"
        >
      </div>
      <div class="col-sm-3 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-teal w-100">Cari</button>
        <?php if ($keyword !== ''): ?>
          <a href="/index.php" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <div class="panel overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-3">Kode</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th class="text-end">Stok</th>
              <th>Kondisi</th>
              <th>Lokasi</th>
              <th class="text-center pe-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($barangList)): ?>
              <tr>
                <td colspan="7" class="text-center py-4 text-muted">Belum ada data barang.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($barangList as $row): ?>
                <tr>
                  <td class="ps-3"><code><?= e($row['kode_barang']) ?></code></td>
                  <td><?= e($row['nama_barang']) ?></td>
                  <td><span class="badge badge-kat"><?= e($row['nama_kategori']) ?></span></td>
                  <td class="text-end"><?= (int) $row['stok'] ?></td>
                  <td><?= e($row['kondisi']) ?></td>
                  <td><?= e($row['lokasi']) ?></td>
                  <td class="text-center pe-3 text-nowrap">
                    <a href="/barang/edit.php?id=<?= (int) $row['id_barang'] ?>"
                       class="btn btn-sm btn-outline-secondary">Edit</a>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger btn-hapus"
                      data-bs-toggle="modal"
                      data-bs-target="#modalHapusBarang"
                      data-id="<?= (int) $row['id_barang'] ?>"
                      data-kode="<?= e($row['kode_barang']) ?>"
                      data-nama="<?= e($row['nama_barang']) ?>"
                    >Hapus</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal fade" id="modalHapusBarang" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header bg-danger text-white">
          <h2 class="modal-title fs-6" id="modalHapusLabel">Konfirmasi Hapus Barang</h2>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p class="mb-2">Yakin ingin menghapus data inventaris ini?</p>
          <div class="p-3 bg-light rounded border small">
            <div><strong>Kode:</strong> <code id="hapusKode">-</code></div>
            <div><strong>Nama:</strong> <span id="hapusNama">-</span></div>
          </div>
          <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <form action="/barang/delete.php" method="post" class="m-0">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id_barang" id="hapusIdBarang" value="">
            <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const modalHapus = document.getElementById('modalHapusBarang');
    if (modalHapus) {
      modalHapus.addEventListener('show.bs.modal', (event) => {
        const btn = event.relatedTarget;
        if (!btn) return;
        document.getElementById('hapusIdBarang').value = btn.getAttribute('data-id') || '';
        document.getElementById('hapusKode').textContent = btn.getAttribute('data-kode') || '-';
        document.getElementById('hapusNama').textContent = btn.getAttribute('data-nama') || '-';
      });
    }
  </script>
</body>
</html>