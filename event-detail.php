<?php
$title = 'Detail Event'; $nav = 'event'; $theme = 'pesta';
require __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$r = $id ? row('SELECT * FROM acara WHERE id = ?', [$id]) : [];
if ($id && !$r) http_response_code(404);
$title = $r['nama'] ?? 'Detail Event';
require __DIR__ . '/includes/header.php';
if ($id && !$r) { echo sec_open('Event tidak ditemukan'), '<p style="text-align:center"><a class="btn blue" href="' . e(url('event.php')) . '">Kembali ke Event</a></p>', sec_close(); require __DIR__ . '/includes/footer.php'; exit; }
$lain = list_or(rows('SELECT * FROM acara WHERE id <> ? ORDER BY id DESC LIMIT 3', [$id]), 3);
$info = [['Tanggal', isset($r['tanggal']) ? tgl($r['tanggal']) : '[tanggal]'], ['Jam', $r['jam'] ?? '[jam]'], ['Tempat', $r['tempat'] ?? '[tempat]']];
?>
<div class="w crumb"><a href="<?= e(url('event.php')) ?>">Event</a> &rsaquo; <?= e($r['nama'] ?? '[nama kegiatan]') ?></div>
<?= sec_open() ?>
<div class="split" style="grid-template-columns:1.2fr 1fr;align-items:start">
  <?= ph_box($r['foto'] ?? null, 'foto kegiatan', 440, 4) ?>
  <div class="box">
    <span class="tag" style="background:var(--p1)">Event</span>
    <h1 style="font-size:38px;margin:8px 0 0"><?= e($r['nama'] ?? '[nama kegiatan]') ?></h1>
    <div class="info"><?php foreach ($info as $i => [$k, $v]): ?><div class="c<?= $i + 2 ?>"><b><?= e($k) ?></b><?= e($v) ?></div><?php endforeach; ?></div>
    <h3 style="font-size:20px;margin-bottom:8px">Keterangan Acara</h3>
    <p style="font-size:16px;line-height:1.8;white-space:pre-line"><?= e($r['keterangan'] ?? '[keterangan acara]') ?></p>
    <p style="margin-top:20px"><a class="btn" href="<?= e(url('kontak.php')) ?>">Hubungi Kami</a> <a class="btn blue" href="<?= e(url('event.php')) ?>">&larr; Kembali</a></p>
  </div>
</div>
<?= sec_close(), sec_open('Event Lainnya', '', 'c2') ?>
<?= grid(3, array_map(fn($x, $i) => kcard($x, $i, isset($x['id']) ? url('event-detail.php?id=' . $x['id']) : '#', 'foto kegiatan', 110), $lain, array_keys($lain))) ?>
<?= sec_close() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
