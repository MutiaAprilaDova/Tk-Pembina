<?php
$title = 'Sambutan Kepala Sekolah'; $nav = 'profil'; $theme = 'bunga';
require __DIR__ . '/includes/header.php';
echo hero('Sambutan Kepala Sekolah', 'Pesan hangat untuk keluarga ' . SITE_NAME . '.', PROFIL_CHIPS, 0), sec_open();
?>
<div class="split" style="grid-template-columns:minmax(200px,240px) 1fr;align-items:start">
  <?= foto(s('foto_kepsek'), 'foto kepala sekolah', 'c6', 'width:100%;max-width:240px;height:270px;min-height:0;justify-self:center;border-radius:120px 120px 28px 28px;border:6px solid #fff') ?>
  <div class="box" style="padding:56px 64px;display:flex;flex-direction:column;min-height:560px">
    <div class="quote">&ldquo;</div>
    <p style="font-size:21px;line-height:1.9;flex:1;margin:16px 0 28px;white-space:pre-line"><?= e(s('sambutan_isi', '[isi sambutan kepala sekolah]')) ?></p>
    <h3 style="font-size:28px"><?= e(s('sambutan_nama', '[nama kepala sekolah]')) ?></h3>
    <p>Kepala <?= e(SITE_NAME) ?></p>
  </div>
</div>
<?php echo sec_close(); require __DIR__ . '/includes/footer.php';