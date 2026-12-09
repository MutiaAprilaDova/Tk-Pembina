<?php
$title = 'Artikel'; $nav = 'artikel'; $theme = 'buku';
require __DIR__ . '/includes/header.php';
$list = rows("SELECT * FROM artikel WHERE status = 'terbit' ORDER BY tanggal DESC, id DESC");
$utama = $list ? array_shift($list) : [];
$list = list_or($list, 6);
echo hero('Artikel', 'Cerita dan tips untuk orang tua.'), sec_open();
$href = fn($r) => isset($r['id']) ? url('artikel-detail.php?id=' . $r['id']) : url('artikel-detail.php');
?>
<a class="card split" href="<?= e($href($utama)) ?>" style="grid-template-columns:1.2fr 1fr;padding:20px;margin-bottom:24px">
  <?= ph_box($utama['foto'] ?? null, 'foto artikel utama', 220, 3) ?>
  <div><h3 style="font-size:26px;margin:0 0 8px"><?= e($utama['judul'] ?? '[judul artikel utama]') ?></h3>
    <p style="font-size:16px"><?= e(isset($utama['isi']) ? mb_strimwidth($utama['isi'], 0, 180, '…') : '[ringkasan artikel]') ?></p>
    <p style="color:var(--pk);font-weight:700;margin-top:10px">Baca cerita</p></div>
</a>
<?php
echo grid(3, array_map(fn($r, $i) => kcard($r, $i, $href($r), 'foto artikel', 150, '<p style="margin-top:6px">' . e(isset($r['tanggal']) ? tgl($r['tanggal']) : '[tanggal]') . '</p>'), $list, array_keys($list)));
echo sec_close(); require __DIR__ . '/includes/footer.php';
