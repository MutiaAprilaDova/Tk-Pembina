<?php
$title = 'Tenaga Pengajar'; $nav = 'profil'; $theme = 'pelangi';
require __DIR__ . '/includes/header.php';
$guru = list_or(rows('SELECT * FROM guru ORDER BY id ASC'), 8);
echo hero('Tenaga Pengajar', 'Guru-guru yang sabar, kreatif, dan penyayang.', PROFIL_CHIPS, 2), sec_open();
echo grid(4, array_map(fn($r, $i) => '<div class="card" style="text-align:center;padding:20px">' . foto($r['foto'] ?? null, 'foto guru', 'c' . ($i % 6 + 1) . ' round') . '<h3 style="margin-top:14px">' . e($r['nama'] ?? '[nama guru]') . '</h3><p>' . e($r['jabatan'] ?? '[jabatan]') . '</p></div>', $guru, array_keys($guru)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
