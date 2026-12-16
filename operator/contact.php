<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$g = [['title' => 'Informasi kontak sekolah', 'fields' => [
    ['key' => 'kontak_alamat', 'label' => 'Alamat', 'ph' => '[alamat]'],
    ['key' => 'kontak_telepon', 'label' => 'Telepon', 'ph' => '[telepon]'],
    ['key' => 'kontak_email', 'label' => 'Email', 'ph' => '[email]'],
    ['key' => 'kontak_latitude', 'label' => 'Latitude lokasi peta', 'ph' => '-0.471133'],
    ['key' => 'kontak_longitude', 'label' => 'Longitude lokasi peta', 'ph' => '100.757988'],
]]];
settings_handle('kontak', $g);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_pesan'] ?? '') !== '') {
    if (!csrf_ok()) flash('Sesi form habis.', 'err');
    else { $id = (int)($_POST['id'] ?? 0); if ($_POST['_pesan'] === 'hapus') q('DELETE FROM pesan WHERE id = ?', [$id]); else q('UPDATE pesan SET dibaca = 1 WHERE id = ?', [$id]); }
    redirect($_SERVER['PHP_SELF']);
}
$pesan = rows('SELECT * FROM pesan ORDER BY id DESC LIMIT 100');
op_top('contact', 'Contact Us'); op_head('Contact Us', 'Pesan dari pengunjung dan informasi kontak sekolah.');
?>
<div class="g g2 rs" style="align-items:start">
  <div class="cd"><h3 style="margin-bottom:6px">Pesan Masuk <span class="m">(<?= count($pesan) ?>)</span></h3>
    <?php if (!$pesan): ?><p class="m" style="padding:24px 0">Belum ada pesan masuk.</p><?php endif; ?>
    <?php foreach ($pesan as $p): ?>
      <div class="msgb">
        <div class="row"><span class="av" style="background:var(--tint);color:var(--ac);width:40px;height:40px"><?= e(mb_strtoupper(mb_substr($p['nama'], 0, 1))) ?></span>
          <span style="flex:1;min-width:0"><b><?= e($p['nama']) ?></b> <?php if (!$p['dibaca']): ?><span class="dot" title="Belum dibaca"></span><?php endif; ?><br><span class="m"><?= e($p['email']) ?> &middot; <?= e(tgl($p['dibuat'])) ?></span></span></div>
        <p style="line-height:1.7;margin:10px 0;white-space:pre-line"><?= e($p['isi']) ?></p>
        <form method="post" class="row" data-confirm="Hapus pesan ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <?php if (!$p['dibaca']): ?><button class="b b2" name="_pesan" value="baca">Tandai dibaca</button><?php endif; ?><button class="b b2" name="_pesan" value="hapus" style="color:#B42318">Hapus</button></form>
      </div>
    <?php endforeach; ?>
  </div>
  <div><?php settings_render('kontak', $g, 'Simpan Kontak'); ?></div>
</div>
<?php op_bottom();
