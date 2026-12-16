<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (operator_user()) {
    redirect(url('operator/dashboard.php'));
}

$error = '';
$info = !empty($_SESSION['operator_session_expired'])
    ? 'Sesi Anda berakhir setelah 15 menit tidak aktif. Silakan masuk kembali.'
    : '';
unset($_SESSION['operator_session_expired']);

// Kredensial operator utama
$expectedUsername = 'TK PEMBINA';
$expectedPassword = 'SistemInformasi25.03';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? 'login');

    if ($action === 'forgot') {
        $usernameForgot = trim((string)($_POST['username'] ?? ''));
        if ($usernameForgot === '') {
            $error = 'Masukkan username terlebih dahulu untuk reset password.';
        } else {
            $foundUser = null;
            if (function_exists('row')) {
                $foundUser = row('SELECT id, nama FROM pengguna WHERE nama = ? LIMIT 1', [$usernameForgot]);
            }

            if ($foundUser || $usernameForgot === $expectedUsername) {
                $targetName = $foundUser ? (string)$foundUser['nama'] : $expectedUsername;
                $info = 'Permintaan reset password untuk akun "' . htmlspecialchars($targetName, ENT_QUOTES, 'UTF-8') . '" telah dicatat. Silakan hubungi admin/pengelola sistem.';
            } else {
                $error = 'Username tidak ditemukan.';
            }
        }
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $authenticatedUser = null;

            // 1. Cek ke tabel pengguna di database jika helper row() tersedia
            if (function_exists('row')) {
                $dbUser = row('SELECT id, nama, password_hash, warna FROM pengguna WHERE nama = ? LIMIT 1', [$username]);
                if (
                    $dbUser
                    && !empty($dbUser['password_hash'])
                    && password_verify($password, (string)$dbUser['password_hash'])
                ) {
                    $authenticatedUser = [
                        'id'    => (int)$dbUser['id'],
                        'nama'  => (string)$dbUser['nama'],
                        'warna' => (string)($dbUser['warna'] ?: 'blue'),
                    ];
                }
            }

            // 2. Fallback kredensial utama TK PEMBINA / SistemInformasi25.03
            if (
                !$authenticatedUser
                && $username === $expectedUsername
                && password_verify($password, password_hash($expectedPassword, PASSWORD_DEFAULT))
            ) {
                $authenticatedUser = [
                    'id'    => 1,
                    'nama'  => $expectedUsername,
                    'warna' => 'blue',
                ];
            }

            if ($authenticatedUser) {
                session_regenerate_id(true);
                $_SESSION['operator'] = $authenticatedUser;
                $_SESSION['operator_last_activity'] = time();
                redirect(url('operator/dashboard.php'));
            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Operator - TK Pembina</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    body {
      min-height: 100vh;
      background-color: #fbf6eb;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px;
    }

    .panel-outer {
      width: 100%;
      max-width: 1080px;
      background-color: #e4eefb;
      border-radius: 26px;
      padding: 48px 52px;
      display: grid;
      grid-template-columns: 1.25fr 0.78fr;
      gap: 36px;
      align-items: center;
    }

    .eyebrow {
      font-size: 13px;
      font-weight: 700;
      color: #1f8a70;
      margin-bottom: 10px;
    }

    .hero-title {
      font-size: 36px;
      line-height: 1.18;
      font-weight: 800;
      color: #1d2d3a;
      margin-bottom: 14px;
    }

    .hero-desc {
      font-size: 15px;
      line-height: 1.5;
      color: #4b5c6b;
      margin-bottom: 10px;
      max-width: 440px;
    }

    .hero-note {
      font-size: 12px;
      color: #64748b;
    }

    .login-card {
      background-color: #ffffff;
      border-radius: 20px;
      padding: 32px 28px;
      box-shadow: 0 12px 28px rgba(29, 45, 58, 0.08);
    }

    .card-title {
      font-size: 24px;
      font-weight: 800;
      color: #1d2d3a;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 14px;
    }

    .form-group label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      height: 44px;
      padding: 0 14px;
      border: 1px solid transparent;
      border-radius: 10px;
      background-color: #f1f3f5;
      font-size: 13.5px;
      color: #1d2d3a;
      outline: none;
      transition: background-color 0.2s, border-color 0.2s, box-shadow 0.2s;
    }

    .form-group input::placeholder {
      color: #94a3b8;
    }

    .form-group input:focus {
      background-color: #ffffff;
      border-color: #268978;
      box-shadow: 0 0 0 3px rgba(38, 137, 120, 0.15);
    }

    .password-field {
      position: relative;
    }

    .password-field input {
      padding-right: 92px;
    }

    .password-toggle {
      position: absolute;
      top: 50%;
      right: 12px;
      transform: translateY(-50%);
      border: 0;
      padding: 6px 2px;
      background: transparent;
      color: #268978;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
    }

    .password-toggle:focus-visible {
      outline: 2px solid #268978;
      outline-offset: 2px;
      border-radius: 3px;
    }

    .btn-login {
      width: 100%;
      height: 44px;
      margin-top: 6px;
      border: none;
      border-radius: 10px;
      background-color: #268978;
      color: #ffffff;
      font-size: 13.5px;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.15s;
    }

    .btn-login:hover {
      background-color: #1e7062;
    }

    .btn-login:active {
      transform: scale(0.99);
    }

    .btn-forgot {
      width: 100%;
      height: 38px;
      margin-top: 10px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      background-color: #f8fafc;
      color: #334155;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s, border-color 0.2s, color 0.2s;
    }

    .btn-forgot:hover {
      background-color: #ecfdf5;
      border-color: #6ee7b7;
      color: #065f46;
    }

    .alert {
      padding: 10px 12px;
      border-radius: 10px;
      font-size: 12.5px;
      margin-bottom: 14px;
    }

    .alert-error {
      background-color: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fecaca;
    }

    .alert-info {
      background-color: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    @media (max-width: 820px) {
      .panel-outer {
        grid-template-columns: 1fr;
        padding: 28px 22px;
        border-radius: 20px;
      }

      .hero-title {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
  <div class="panel-outer">
    <div>
      <div class="eyebrow">Area Operator</div>
      <h1 class="hero-title">Selamat datang kembali!</h1>
      <p class="hero-desc">Silakan masuk untuk mengelola informasi dan konten website TK Pembina.</p>
      <p class="hero-note">Akses khusus operator sekolah.</p>
    </div>

    <div class="login-card">
      <h2 class="card-title">Login Operator</h2>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <?php if ($info !== ''): ?>
        <div class="alert alert-info"><?= htmlspecialchars($info, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            placeholder="Masukkan username"
            autocomplete="username"
            required
          />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-field">
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Masukkan password"
              autocomplete="current-password"
              required
            />
            <button
              type="button"
              class="password-toggle"
              id="passwordToggle"
              aria-label="Tampilkan password"
              aria-pressed="false"
            >Tampilkan</button>
          </div>
        </div>

        <button type="submit" name="action" value="login" class="btn-login">
          Masuk ke Dashboard
        </button>

        <button type="submit" name="action" value="forgot" class="btn-forgot" formnovalidate>
          Forgot Password
        </button>
      </form>
    </div>
  </div>
  <script>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');

    passwordToggle.addEventListener('click', () => {
      const showPassword = passwordInput.type === 'password';
      passwordInput.type = showPassword ? 'text' : 'password';
      passwordToggle.textContent = showPassword ? 'Sembunyikan' : 'Tampilkan';
      passwordToggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
      passwordToggle.setAttribute('aria-pressed', String(showPassword));
    });
  </script>
</body>
</html>