<?php
/** Akun saya: operator mengganti password sendiri. */
require __DIR__ . '/includes/layout.php';
$u = operator_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lama = (string)($_POST['lama'] ?? ''); $baru = (string)($_POST['baru'] ?? ''); $ulang = (string)($_POST['ulang'] ?? '');
    $row = row('SELECT password_hash FROM pengguna WHERE id = ?', [$u['id']]);
    if (!csrf_ok()) flash('Sesi form habis. Coba lagi.', 'err');
    elseif (!$row || !password_verify($lama, $row['password_hash'])) flash('Password lama salah.', 'err');
    elseif (mb_strlen($baru) < 8) flash('Password baru minimal 8 karakter.', 'err');
    elseif ($baru !== $ulang) flash('Pengulangan password baru tidak sama.', 'err');
    else { q('UPDATE pengguna SET password_hash = ? WHERE id = ?', [password_hash($baru, PASSWORD_DEFAULT), $u['id']]); session_regenerate_id(true); flash('Password berhasil diganti.'); }
    redirect($_SERVER['PHP_SELF']);
}
op_top('akun', 'Akun Saya');
op_head('Akun Saya', 'Masuk sebagai ' . $u['nama'] . '. Ganti password secara berkala.');
?>
<form class="cd pwd" method="post" autocomplete="off">
  <?= csrf_field() ?>
  <label class="l" for="lama">Password lama</label><input class="in" id="lama" name="lama" type="password" autocomplete="current-password" required>
  <label class="l" for="baru">Password baru (minimal 8 karakter)</label><input class="in" id="baru" name="baru" type="password" autocomplete="new-password" minlength="8" required>
  <label class="l" for="ulang">Ulangi password baru</label><input class="in" id="ulang" name="ulang" type="password" autocomplete="new-password" minlength="8" required>
  <p style="margin-top:20px"><button class="b" type="submit">Ganti Password</button></p>
</form>
<?php op_bottom();
