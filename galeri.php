<?php
$title = 'Galeri'; $nav = 'galeri'; $theme = 'foto';
require __DIR__ . '/includes/header.php';
$kat = trim((string)($_GET['k'] ?? ''));
$cats = array_column(rows("SELECT DISTINCT kategori FROM galeri WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori"), 'kategori');
$data = $kat !== '' ? rows('SELECT * FROM galeri WHERE kategori = ? ORDER BY id DESC', [$kat]) : rows('SELECT * FROM galeri ORDER BY id DESC');
$data = list_or($data, 9);
echo hero('Galeri Kegiatan', 'Momen bahagia anak-anak kami. Klik foto untuk melihat keterangannya.'), sec_open();
?>
<div class="chips" style="margin:0 0 20px">
  <a class="chip<?= $kat === '' ? ' on' : '' ?>" href="<?= e(url('galeri.php')) ?>">Semua</a>
  <?php foreach ($cats ?: ['[kategori]', '[kategori]', '[kategori]'] as $c): ?><a class="chip<?= $kat === $c ? ' on' : '' ?>" href="<?= e(url('galeri.php?k=' . rawurlencode($c))) ?>"><?= e($c) ?></a><?php endforeach; ?>
</div>
<?php
echo grid(3, array_map(function ($r, $i) {
    $attrs = isset($r['id']) ? ' data-modal="1" data-nama="' . e($r['nama']) . '" data-info="' . e(trim(tgl($r['tanggal'] ?? null) . ' · ' . ($r['tempat'] ?? ''), ' ·')) . '" data-ket="' . e($r['keterangan'] ?? '') . '" data-foto="' . e(!empty($r['foto']) ? asset('uploads/' . basename($r['foto'])) : '') . '"' : '';
    return kcard($r, $i, isset($r['id']) ? url('kegiatan-detail.php?jenis=galeri&id=' . $r['id']) : '#', 'foto kegiatan', 190, '', $attrs);
}, $data, array_keys($data)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
