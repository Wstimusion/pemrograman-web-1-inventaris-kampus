<?php
// Halaman dan proses autentikasi pengguna dengan password_verify()
require __DIR__ . '/../config/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $usernameInput = $username;
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id_user, username, password_hash, nama_lengkap, role
             FROM users
             WHERE username = :username
             LIMIT 1'
        );
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']      = (int) $user['id_user'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role']         = $user['role'];

            header('Location: /index.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Inventaris Kampus</title>
  <style>
    :root {
      --bg-page: #edf2f4;
      --card-bg: #ffffff;
      --text-main: #1f2937;
      --text-muted: #6b7280;
      --border-soft: #d1d5db;
      --teal: #0f766e;
      --teal-hover: #115e59;
      --badge-bg: #e6f2ef;
      --badge-text: #2d6a5e;
      --err-bg: #f9e6e6;
      --err-border: #e5b8b8;
      --err-text: #9b2c2c;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: var(--bg-page);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
      color: var(--text-main);
    }

    .auth-card {
      width: 100%;
      max-width: 420px;
      background: var(--card-bg);
      border-radius: 18px;
      padding: 34px 32px;
      box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }

    .auth-badge {
      display: inline-block;
      background: var(--badge-bg);
      color: var(--badge-text);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      padding: 6px 12px;
      border-radius: 8px;
      margin-bottom: 14px;
    }

    .auth-title {
      margin: 0 0 8px;
      font-size: 28px;
      font-weight: 700;
      color: #111827;
    }

    .auth-subtitle {
      margin: 0 0 22px;
      font-size: 14px;
      line-height: 1.5;
      color: var(--text-muted);
    }

    .auth-alert {
      background: var(--err-bg);
      border: 1px solid var(--err-border);
      color: var(--err-text);
      border-radius: 10px;
      padding: 12px 14px;
      font-size: 13px;
      line-height: 1.45;
      margin-bottom: 18px;
    }

    .field {
      margin-bottom: 16px;
    }

    .field label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: #374151;
      margin-bottom: 6px;
    }

    .field input {
      width: 100%;
      height: 46px;
      padding: 0 14px;
      font-size: 15px;
      color: #111827;
      background: #fff;
      border: 1px solid var(--border-soft);
      border-radius: 10px;
      outline: none;
      transition: border-color 0.15s, box-shadow 0.15s;
    }

    .field input:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
    }

    .btn-submit {
      width: 100%;
      height: 46px;
      margin-top: 6px;
      border: none;
      border-radius: 10px;
      background: var(--teal);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.15s;
    }

    .btn-submit:hover {
      background: var(--teal-hover);
    }
  </style>
</head>
<body>
  <main class="auth-card">
    <div class="auth-badge">Inventaris Kampus</div>
    <h1 class="auth-title">Login Inventaris</h1>
    <p class="auth-subtitle">Masuk untuk mengelola data barang.</p>

    <?php if ($error !== ''): ?>
      <div class="auth-alert" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <form method="post" action="" autocomplete="on">
      <div class="field">
        <label for="username">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          value="<?= htmlspecialchars($usernameInput, ENT_QUOTES, 'UTF-8') ?>"
          required
          autofocus
        >
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          required
        >
      </div>

      <button type="submit" class="btn-submit">Masuk</button>
    </form>
  </main>
</body>
</html