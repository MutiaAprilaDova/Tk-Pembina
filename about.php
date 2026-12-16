<?php
$title = 'About Us'; $nav = 'profil'; $theme = 'laut';
require __DIR__ . '/includes/header.php';
$kg = list_or(rows('SELECT * FROM galeri ORDER BY id DESC LIMIT 3'), 3);
echo hero('About Us', 'Mengenal ' . SITE_NAME . '.', PROFIL_CHIPS, 3), sec_open('', '', 'about-content');
echo foto(s('foto_tk'), 'FOTO TK PEMBINA', 'c2 parallax about-photo', 'min-height:340px;height:340px');
?>
<div class="box about-story" style="margin:28px 0"><p style="font-size:18px;line-height:1.8;white-space:pre-line"><?= e(s('about_text', '[cerita tentang TK Pembina]')) ?></p></div>
<?php
echo grid(3, array_map(fn($r, $i) => kcard($r, $i, isset($r['id']) ? url('kegiatan-detail.php?jenis=galeri&id=' . $r['id']) : url('galeri.php')), $kg, array_keys($kg)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
