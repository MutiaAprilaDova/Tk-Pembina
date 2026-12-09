<?php
$title = 'Detail Artikel'; $nav = 'artikel'; $theme = 'buku'; $progress = true;
require __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$a = $id ? row("SELECT * FROM artikel WHERE id = ? AND status = 'terbit'", [$id]) : [];
if ($id && !$a) { http_response_code(404); $title = 'Artikel tidak ditemukan'; }
else { $title = $a['judul'] ?? 'Detail Artikel'; }
require __DIR__ . '/includes/header.php';
if ($id && !$a) { echo sec_open('Artikel tidak ditemukan', 'Artikel ini belum terbit atau sudah dihapus.'), '<p style="text-align:center"><a class="btn blue" href="' . e(url('artikel.php')) . '">Kembali ke Artikel</a></p>', sec_close(); require __DIR__ . '/includes/footer.php'; exit; }
$lain = list_or(rows("SELECT * FROM artikel WHERE status = 'terbit' AND id <> ? ORDER BY id DESC LIMIT 3", [$id]), 3);
?>
<div class="w crumb"><a href="<?= e(url('artikel.php')) ?>">Artikel</a> &rsaquo; <?= e($a['judul'] ?? '[judul artikel]') ?></div>
<?= sec_open() ?>
<div style="max-width:860px;margin:0 auto">
  <span class="tag"><?= e($a['kategori'] ?? '[kategori]') ?></span>
  <h1 style="font-size:42px;margin:6px 0"><?= e($a['judul'] ?? '[judul artikel]') ?></h1>
  <p><b><?= e(isset($a['tanggal']) ? tgl($a['tanggal']) : '[tanggal]') ?> &middot; <?= e($a['penulis'] ?? '[penulis]') ?></b></p>
  <div style="margin:20px 0"><?= ph_box($a['foto'] ?? null, 'foto artikel', 380, 3) ?></div>
  <div class="box"><p style="font-size:17px;line-height:1.9;white-space:pre-line"><?= e($a['isi'] ?? '[isi artikel]') ?></p></div>
  <p style="margin-top:20px"><a class="btn blue" href="<?= e(url('artikel.php')) ?>">&larr; Kembali ke Artikel</a></p>
</div>
<?= sec_close(), sec_open('Artikel Lainnya', '', 'c5') ?>
<?= grid(3, array_map(fn($r, $i) => kcard($r, $i, isset($r['id']) ? url('artikel-detail.php?id=' . $r['id']) : '#', 'foto artikel', 120), $lain, array_keys($lain))) ?>
<?= sec_close() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
