<?php
$title = 'Minat dan Bakat'; $nav = 'program'; $theme = 'seni';
require __DIR__ . '/includes/header.php';
$data = list_or(rows('SELECT * FROM minat WHERE aktif = 1 ORDER BY id DESC'), 6);
echo hero('Pengembangan Minat dan Bakat', 'Temukan bakat istimewa setiap anak.'), sec_open();
echo grid(3, array_map(fn($r, $i) => kcard($r, $i, isset($r['id']) ? url('kegiatan-detail.php?jenis=minat&id=' . $r['id']) : '#', 'foto kegiatan', 170), $data, array_keys($data)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
