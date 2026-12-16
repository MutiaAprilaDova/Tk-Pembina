<?php
require __DIR__ . '/includes/functions.php';
// Kirim pesan (Post-Redirect-Get supaya tidak terkirim dua kali saat halaman dimuat ulang)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string)($_POST['nama'] ?? '')); $email = trim((string)($_POST['email'] ?? '')); $isi = trim((string)($_POST['isi'] ?? ''));
    if (!csrf_ok()) flash('Sesi form habis, coba kirim lagi.', 'err');
    elseif ($nama === '' || $isi === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Isi nama, email yang benar, dan pesan.', 'err');
    elseif (mb_strlen($isi) > 3000) flash('Pesan terlalu panjang (maksimal 3000 karakter).', 'err');
    else { q('INSERT INTO pesan (nama, email, isi, dibaca, dibuat) VALUES (?, ?, ?, 0, ?)', [mb_substr($nama, 0, 100), $email, $isi, date('Y-m-d H:i:s')]); flash('Terima kasih! Pesan Anda sudah terkirim.'); }
    redirect(url('kontak.php'));
}
$title = 'Contact Us'; $nav = 'kontak'; $theme = 'pos';
$mapLatitude = s('kontak_latitude', '-0.471133');
$mapLongitude = s('kontak_longitude', '100.757988');
$mapUrl = 'https://www.openstreetmap.org/?mlat=' . rawurlencode($mapLatitude)
    . '&mlon=' . rawurlencode($mapLongitude)
    . '#map=16/' . rawurlencode($mapLatitude) . '/' . rawurlencode($mapLongitude);
require __DIR__ . '/includes/header.php';
echo hero('Contact Us', 'Kami senang mendengar dari Anda.'), sec_open();
?>
<div class="grid g2" style="align-items:start">
  <form class="box" method="post" action="<?= e(url('kontak.php')) ?>">
    <h3 style="font-size:24px">Kirim Pesan</h3><?= csrf_field() ?>
    <label for="n">Nama</label><input id="n" name="nama" maxlength="100" placeholder="[nama]" required>
    <label for="e">Email</label><input id="e" name="email" type="email" placeholder="[email]" required>
    <label for="m">Pesan</label><textarea id="m" name="isi" rows="4" maxlength="3000" placeholder="[pesan]" required></textarea>
    <p style="margin-top:18px"><button class="btn" type="submit">Kirim</button></p>
  </form>
  <div class="grid">
    <div class="box c2" style="background:var(--p2)"><h3>Informasi Kontak</h3><p style="font-size:16px"><?= e(s('kontak_alamat', '[alamat]')) ?><br><?= e(s('kontak_telepon', '[telepon]')) ?><br><?= e(s('kontak_email', '[email]')) ?></p></div>
    <div
      id="contactMap"
      class="contact-map"
      role="region"
      aria-label="Peta lokasi TK Pembina"
      data-latitude="<?= e($mapLatitude) ?>"
      data-longitude="<?= e($mapLongitude) ?>"
    ></div>
    <p class="contact-map-link">
      <a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener noreferrer">Buka peta di OpenStreetMap</a>
    </p>
  </div>
</div>
<?php echo sec_close(); require __DIR__ . '/includes/footer.php';
