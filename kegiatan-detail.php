<?php
$title = 'Detail Kegiatan'; $nav = 'galeri'; $theme = 'foto';
require __DIR__ . '/includes/functions.php';
$tabel = ['galeri' => ['galeri.php', 'Galeri Kegiatan'], 'program' => ['program.php', 'Program'], 'minat' => ['minat-bakat.php', 'Minat dan Bakat']];
$jenis = $_GET['jenis'] ?? 'galeri'; if (!isset($tabel[$jenis])) $jenis = 'galeri';   // daftar putih: nama tabel tidak diambil mentah dari URL
$id = (int)($_GET['id'] ?? 0);
$r = $id ? row("SELECT * FROM $jenis WHERE id = ?", [$id]) : [];
if ($id && !$r) { http_response_code(404); }
$title = $r['nama'] ?? 'Detail Kegiatan';
require __DIR__ . '/includes/header.php';
if ($id && !$r) { echo sec_open('Data tidak ditemukan'), '<p style="text-align:center"><a class="btn blue" href="' . e(url($tabel[$jenis][0])) . '">Kembali</a></p>', sec_close(); require __DIR__ . '/includes/footer.php'; exit; }
$lain = list_or(rows("SELECT * FROM $jenis WHERE id <> ? ORDER BY id DESC LIMIT 4", [$id]), 4);
$info = [['Tanggal', isset($r['tanggal']) ? tgl($r['tanggal']) : '[tanggal]'], ['Tempat', $r['tempat'] ?? '[tempat]']];
?>
<div class="w crumb"><a href="<?= e(url($tabel[$jenis][0])) ?>"><?= e($tabel[$jenis][1]) ?></a> &rsaquo; <?= e($r['nama'] ?? '[nama kegiatan]') ?></div>
<?= sec_open() ?>
<div class="split" style="grid-template-columns:1.4fr 1fr;align-items:start">
  <div><?= ph_box($r['foto'] ?? null, 'foto kegiatan', 430, 1) ?></div>
  <div class="box">
    <span class="tag"><?= e($r['kategori'] ?? '[kategori]') ?></span>
    <h1 style="font-size:38px;margin:8px 0 0"><?= e($r['nama'] ?? '[nama kegiatan]') ?></h1>
    <?php if ($jenis === 'galeri'): ?><div class="info"><?php foreach ($info as $i => [$k, $v]): ?><div class="c<?= $i + 2 ?>"><b><?= e($k) ?></b><?= e($v) ?></div><?php endforeach; ?></div><?php endif; ?>
    <h3 style="font-size:20px;margin:14px 0 8px">Keterangan Kegiatan</h3>
    <p style="font-size:16px;line-height:1.8;white-space:pre-line"><?= e($r['keterangan'] ?? '[keterangan lengkap kegiatan]') ?></p>
    <p style="margin-top:20px"><a class="btn blue" href="<?= e(url($tabel[$jenis][0])) ?>">&larr; Kembali</a></p>
  </div>
</div>
<?= sec_close(), sec_open('Kegiatan Lainnya', '', 'c3') ?>
<?= grid(4, array_map(fn($x, $i) => kcard($x, $i, isset($x['id']) ? url('kegiatan-detail.php?jenis=' . $jenis . '&id=' . $x['id']) : '#', 'foto kegiatan', 120), $lain, array_keys($lain))) ?>
<?= sec_close() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
