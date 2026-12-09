<?php
$title = 'Visi dan Misi'; $nav = 'profil'; $theme = 'malam';
require __DIR__ . '/includes/header.php';
echo hero('Visi dan Misi', 'Arah dan tujuan kami bersama anak-anak.', PROFIL_CHIPS, 1), sec_open();
?>
<div class="box" style="text-align:center;margin-bottom:32px;background:var(--p3)"><h2 style="font-size:36px">Visi</h2><p style="font-size:20px;line-height:1.7;margin-top:10px"><?= e(s('visi', '[isi visi sekolah]')) ?></p></div>
<h2 style="text-align:center;margin-bottom:20px">Misi</h2>
<div class="grid g2">
  <?php for ($i = 1; $i <= 4; $i++): ?>
    <div class="card c<?= $i + 1 ?>" style="display:flex;gap:16px;align-items:center;padding:22px"><span class="date" style="background:#fff;font-size:24px"><?= $i ?></span><p style="font-size:17px"><?= e(s("misi$i", "[isi misi $i]")) ?></p></div>
  <?php endfor; ?>
</div>
<?php echo sec_close(); require __DIR__ . '/includes/footer.php';
