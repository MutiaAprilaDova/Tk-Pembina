<?php
require __DIR__ . '/includes/layout.php';
$u = operator_user();
$n = fn(string $sql) => (int)val($sql);
$stat = [['Artikel', $n('SELECT COUNT(*) FROM artikel')], ['Foto Galeri', $n('SELECT COUNT(*) FROM galeri')],
    ['Event Mendatang', $n("SELECT COUNT(*) FROM acara WHERE tanggal >= '" . date('Y-m-d') . "'")], ['Pesan Baru', $n('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')]];
$recent = rows('SELECT nama, isi, dibuat FROM pesan ORDER BY id DESC LIMIT 3');
op_top('dashboard', 'Dashboard');
?>
<div class="cd hello">
  <span class="av" style="width:76px;height:76px;font-size:26px"><?= e(operator_initials($u['nama'])) ?></span>
  <div><h1 style="font-size:36px">Hai <?= e($u['nama']) ?></h1>
    <p class="m" style="font-size:16px;margin:8px 0 0;color:var(--ink)">Selamat datang kembali. Berikut ringkasan website <?= e(SITE_NAME) ?>.</p>
    <span class="role">Operator &middot; Pembuat Website</span></div>
</div>
<div class="g g4" style="margin:22px 0">
  <?php foreach ($stat as [$l, $v]): ?><div class="cd" style="padding:18px"><span class="m" style="font-weight:700"><?= e($l) ?></span><div style="font-size:32px;font-weight:800;margin-top:4px"><?= $v ?></div></div><?php endforeach; ?>
</div>
<h2 style="margin-bottom:14px">Kelola Seluruh Data Website</h2>
<div class="g g3" style="margin-bottom:22px">
  <?php foreach (array_slice(OP_MENU, 1) as $k => [$label, $file, $d]): ?>
    <a href="<?= e(url('operator/' . $file)) ?>" class="cd tile" style="display:flex;gap:14px;align-items:center;padding:18px">
      <span class="tico"><svg class="i" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="<?= $d ?>"/></svg></span>
      <span><b style="display:block"><?= e($label) ?></b><span class="m">Kelola data</span></span></a>
  <?php endforeach; ?>
</div>
<div class="cd"><h2 style="margin-bottom:6px">Pesan Terakhir</h2>
  <?php if (!$recent): ?><p class="m" style="padding:12px 0">Belum ada pesan masuk.</p><?php endif; ?>
  <?php foreach ($recent as $r): ?><div class="row" style="padding:12px 0;border-top:1px solid var(--line)"><span class="av" style="width:32px;height:32px;font-size:11px;background:var(--tint);color:var(--ac)"><?= e(mb_strtoupper(mb_substr($r['nama'], 0, 1))) ?></span><span style="flex:1;min-width:0"><b><?= e($r['nama']) ?></b> <span class="m"><?= e(mb_strimwidth($r['isi'], 0, 90, '…')) ?></span></span><span class="m"><?= e(tgl($r['dibuat'], true)) ?></span></div><?php endforeach; ?>
</div>
<?php op_bottom();
