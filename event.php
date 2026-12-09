<?php
$title = 'Event'; $nav = 'event'; $theme = 'pesta';
require __DIR__ . '/includes/header.php';
$data = list_or(rows('SELECT * FROM acara ORDER BY tanggal ASC, id ASC'), 4);
echo hero('Event Sekolah', 'Acara yang menunggu kehadiran Anda.'), sec_open(), '<div class="grid">';
foreach ($data as $i => $r):
    $t = isset($r['tanggal']) ? strtotime($r['tanggal']) : null; ?>
  <a class="card" href="<?= e(isset($r['id']) ? url('event-detail.php?id=' . $r['id']) : '#') ?>" style="display:flex;gap:18px;align-items:center">
    <div class="date c<?= $i % 6 + 1 ?>"><span style="font-size:22px"><?= $t ? date('j', $t) : '[ ]' ?></span><span style="font-size:11px"><?= $t ? strtoupper(substr(tgl($r['tanggal'], true), strpos(tgl($r['tanggal'], true), ' ') + 1, 3)) : 'BLN' ?></span></div>
    <div style="flex:1"><h3 style="margin:0;font-size:22px"><?= e($r['nama'] ?? '[nama kegiatan]') ?></h3><p><?= e(($r['tempat'] ?? '[tempat]') . ' · ' . ($r['jam'] ?? '[jam]')) ?></p></div>
    <?= foto($r['foto'] ?? null, 'foto kegiatan', 'c' . (($i + 1) % 6 + 1), 'width:200px;min-height:90px;height:90px') ?>
  </a>
<?php endforeach;
echo '</div>', sec_close(); require __DIR__ . '/includes/footer.php';
