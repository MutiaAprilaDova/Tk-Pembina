<?php
$title = 'Beranda'; $nav = 'beranda'; $theme = 'home';
require __DIR__ . '/includes/header.php';
$sejarah = list_or(rows('SELECT * FROM sejarah ORDER BY tahun ASC, id ASC LIMIT 4'), 4);
$program = list_or(rows("SELECT * FROM program WHERE status = 'tampil' ORDER BY id DESC LIMIT 3"), 3);
$galeri  = list_or(rows('SELECT * FROM galeri ORDER BY id DESC LIMIT 4'), 4);
?>
<section class="home-hero">
  <div class="w hh">
    <div>
      <h1><span class="line">Ayo Melangkah</span><br><span class="hl">Bersama Kami.</span></h1>
      <p class="hp">Berprestasi dan Menjelajah di <?= e(SITE_NAME) ?></p>
      <a class="btn dark hb" href="#tentang">Kenali Kami</a>
    </div>
    <div class="hfw"><span class="flo" style="left:-20px;top:-10px;width:110px;height:110px;background:#FFE066;border-radius:50%"></span><span class="flo" style="right:-10px;bottom:-14px;width:120px;height:120px;background:#FFB3CC;border-radius:36px;transform:rotate(12deg)"></span>
      <?= foto(s('foto_tk'), 'FOTO TK PEMBINA', 'big parallax hf') ?></div>
  </div>
</section>

<div class="mq"><div class="mqt">
  <?php for ($k = 0; $k < 2; $k++) foreach (['Belajar', 'Bermain', 'Bertumbuh', 'Berkarya', 'Bernyanyi', 'Bereksplorasi'] as $w) echo "<span>$w</span><i></i>"; // diulang dua kali agar putarannya mulus ?>
</div></div>

<section class="sec home-about" id="tentang" style="background:#fff">
  <div class="w split" style="grid-template-columns:1fr 1fr">
    <div>
      <p class="eyebrow">Tentang Kami</p>
      <h2 style="font-size:36px;margin:6px 0 14px"><?= e(SITE_NAME) ?></h2>
      <p><?= e(s('tentang_text', '[deskripsi singkat TK Pembina: lokasi, jenjang, dan pengelola]')) ?></p>
      <p style="margin-top:22px"><a class="btn dark" href="<?= e(url('about.php')) ?>">Selengkapnya</a></p>
    </div>
    <?= foto(s('foto_gedung'), 'foto gedung sekolah', 'c4', 'min-height:340px;height:340px') ?>
  </div>
</section>

<section class="sec home-history" style="background:#FFF6CC">
  <div class="w">
    <p class="eyebrow" style="text-align:center">Sejarah TK</p>
    <h2 style="margin:6px 0 10px;text-align:center">Perjalanan <?= e(SITE_NAME) ?></h2>
    <p style="text-align:center;max-width:700px;margin:0 auto 30px"><?= e(s('sejarah_intro', '[cerita singkat sejarah berdirinya TK Pembina]')) ?></p>
    <div class="tl grid g4"><span class="tl-line" aria-hidden="true"></span>
      <?php foreach ($sejarah as $i => $r): ?>
        <div><div class="dot"></div>
          <div class="card"><h3><?= e($r['tahun'] ?? '[tahun]') ?></h3><?= ph_box($r['foto'] ?? null, 'foto kegiatan', 110, $i + 1) ?><p style="margin-top:10px"><?= e($r['peristiwa'] ?? '[peristiwa penting]') ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec prog home-program" style="background:#fff">
  <div class="w">
    <p class="eyebrow">Program Kami</p>
    <h2 style="margin:6px 0 28px;text-align:left">Keunggulan <?= e(SITE_NAME) ?></h2>
    <div class="grid g3">
      <?php foreach ($program as $i => $r): ?>
        <a class="card" href="<?= e(isset($r['id']) ? url('kegiatan-detail.php?jenis=program&id=' . $r['id']) : url('program.php')) ?>">
          <?= ph_box($r['foto'] ?? null, 'foto kegiatan', 240, $i + 1) ?>
          <div class="info"><h3 style="margin-top:0"><?= e($r['nama'] ?? '[nama kegiatan]') ?></h3><p><?= e($r['keterangan'] ?? '[keterangan kegiatan]') ?></p></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec home-gallery" style="background:#E3F7FF">
  <div class="w">
    <p class="eyebrow" style="text-align:center">Galeri</p>
    <h2 style="margin:6px 0 28px;text-align:center">Momen Bahagia Kami</h2>
    <?= grid(4, array_map(fn($r, $i) => kcard($r, $i, isset($r['id']) ? url('kegiatan-detail.php?jenis=galeri&id=' . $r['id']) : url('galeri.php'), 'foto kegiatan', 150), $galeri, array_keys($galeri))) ?>
  </div>
</section>

<section class="sec home-join" style="background:#fff"><div class="w">
  <div class="cta"><div><h2 style="font-size:28px">Yuk, bergabung dengan keluarga kami!</h2><p>Hubungi kami lewat Contact Us.</p></div><a class="btn blue" href="<?= e(url('kontak.php')) ?>">Contact Us</a></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
