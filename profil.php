<?php
$title = 'Profil'; $nav = 'profil'; $theme = 'awan';
require __DIR__ . '/includes/header.php';
$cards = PROFIL_MENU;
echo hero('Profil Sekolah', 'Pilih bagian yang ingin Anda kenali.'), sec_open('', '', 'profil-options');
echo grid(2, array_map(fn($c, $i) => '<a class="card c' . ($i + 1) . '" href="' . e(url($c[1])) . '" style="padding:24px">' . ph_box(null, 'gambar ' . $c[0], 150, 6) . '<h3 style="font-size:24px;margin-top:14px">' . e($c[0]) . '</h3><p style="font-weight:700">Lihat selengkapnya</p></a>', $cards, array_keys($cards)));
echo sec_close();
require __DIR__ . '/includes/footer.php';
