<?php
$title = 'Program'; $nav = 'program'; $theme = 'hutan';
require __DIR__ . '/includes/header.php';
$data = list_or(rows("SELECT * FROM program WHERE status = 'tampil' ORDER BY id DESC"), 6);
echo hero('Program Sekolah', 'Dunia kecil yang penuh petualangan.'), sec_open();
echo grid(3, array_map(fn($r, $i) => kcard($r, $i, isset($r['id']) ? url('kegiatan-detail.php?jenis=program&id=' . $r['id']) : '#', 'foto kegiatan', 170), $data, array_keys($data)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
