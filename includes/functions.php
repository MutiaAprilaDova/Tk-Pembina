<?php
/** Fungsi bantu yang dipakai semua halaman. */
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ---------- keluaran aman & alamat ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_url(): string
{
    static $b = null;
    if ($b === null) {
        $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $d = preg_replace('#/operator$#', '', $d);
        $b = rtrim($d, '/') . '/';
    }
    return $b;
}
function url(string $p = ''): string { return base_url() . ltrim($p, '/'); }
function asset(string $p): string { return url('assets/' . ltrim($p, '/')); }
function redirect(string $to): never { header('Location: ' . $to); exit; }

/* ---------- pengaturan (tabel pengaturan: pasangan k / v) ---------- */
function settings(bool $fresh = false): array
{
    static $s = null;
    if ($s === null || $fresh) {
        $s = [];
        foreach (rows('SELECT k, v FROM pengaturan') as $r) { $s[$r['k']] = (string)$r['v']; }
    }
    return $s;
}
/** Ambil pengaturan; bila kosong pakai teks cadangan (biasanya [placeholder] sesuai desain). */
function s(string $k, string $default = ''): string
{
    $v = settings()[$k] ?? '';
    return $v !== '' ? $v : $default;
}
function set_setting(string $k, string $v): void
{
    if (val('SELECT COUNT(*) FROM pengaturan WHERE k = ?', [$k])) {
        q('UPDATE pengaturan SET v = ? WHERE k = ?', [$v, $k]);
    } else {
        q('INSERT INTO pengaturan (k, v) VALUES (?, ?)', [$k, $v]);
    }
    settings(true);
}

/* ---------- pesan sekali tampil (flash) ---------- */
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$msg, $type]; }
function flash_html(): string
{
    if (empty($_SESSION['flash'])) return '';
    [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']);
    return '<div class="flash ' . e($t) . '" role="status">' . e($m) . '</div>';
}

/* ---------- keamanan form (CSRF) ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(): bool { return isset($_POST['_csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['_csrf']); }

/* ---------- tanggal Indonesia ---------- */
function tgl(?string $d, bool $short = false): string
{
    if (!$d) return '';
    $t = strtotime($d); if (!$t) return '';
    $b = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $m = $b[(int)date('n', $t)];
    return date('j', $t) . ' ' . ($short ? substr($m, 0, 3) : $m) . ' ' . date('Y', $t);
}

/* ---------- foto ---------- */
/** Kotak foto: tampil <img> bila file ada, bila tidak tampil tulisan [placeholder] sesuai desain. */
function foto(?string $file, string $label, string $cls = '', string $style = ''): string
{
    $ok = $file && is_file(UPLOAD_DIR . basename($file));
    $inner = $ok ? '<img src="' . e(asset('uploads/' . basename($file))) . '" alt="' . e($label) . '" loading="lazy">' : e('[' . trim($label, '[]') . ']');
    return '<div class="ph ' . e($cls) . '"' . ($style ? ' style="' . e($style) . '"' : '') . '>' . $inner . '</div>';
}

/** Simpan foto yang diunggah ke assets/uploads. Mengembalikan nama file, atau null bila tidak ada file. */
function save_upload(string $field): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Unggah foto gagal. Coba lagi.');
    if ($f['size'] > UPLOAD_MAX_BYTES) throw new RuntimeException('Foto terlalu besar (maksimal 3 MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Format foto harus JPG, PNG, WEBP, atau GIF.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = bin2hex(random_bytes(10)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) throw new RuntimeException('Foto tidak bisa disimpan. Cek izin folder assets/uploads.');
    return $name;
}
function delete_upload(?string $file): void
{
    if ($file && is_file(UPLOAD_DIR . basename($file))) @unlink(UPLOAD_DIR . basename($file));
}

if (is_file(__DIR__ . '/ui.php')) {
    require_once __DIR__ . '/ui.php';
}