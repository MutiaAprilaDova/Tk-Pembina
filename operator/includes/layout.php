<?php
/** Kerangka halaman operator: op_top() membuka halaman (sidebar + bilah atas), op_bottom() menutupnya. */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_login();

const OP_MENU = [
    'dashboard' => ['Dashboard', 'dashboard.php', 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z'],
    'profil'    => ['Profil', 'profil.php', 'M9 11.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M17.5 11.5a2.5 2.5 0 1 0 0-5M17 14.2c2.7.2 4.5 2.1 4.5 5.3'],
    'sambutan'  => ['Sambutan Kepala Sekolah', 'sambutan.php', 'M4 5h16v11H9l-5 4z'],
    'program'   => ['Program', 'program.php', 'M4 4h11a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3zM8 8h6M8 12h6'],
    'minat'     => ['Minat dan Bakat', 'minat.php', 'M12 3l2.5 5.5 6 .8-4.4 4.1 1.1 6-5.2-3-5.2 3 1.1-6L3.5 9.3l6-.8z'],
    'artikel'   => ['Artikel', 'artikel.php', 'M4 20l1-4L16 5l3 3L8 19zM14 7l3 3'],
    'galeri'    => ['Galeri', 'galeri.php', 'M6 4h12a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3zM4 18l5-5 4 4 3-3 5 5'],
    'event'     => ['Event', 'event.php', 'M6 5h12a3 3 0 0 1 3 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a3 3 0 0 1 3-3zM3 10h18M8 3v4M16 3v4'],
    'contact'   => ['Contact Us', 'contact.php', 'M6 5h12a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3zM3 8l9 6 9-6'],
    'footer'    => ['Footer Website', 'footer.php', 'M6 4h12a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3zM3 15h18'],
];
const OP_ACCENT = [
    'profil' => ['#4F46E5', '#EEF0FF'], 'sambutan' => ['#BE185D', '#FDEAF3'], 'program' => ['#0F766E', '#E3F5F2'], 'minat' => ['#B45309', '#FDF1DC'],
    'artikel' => ['#7C3AED', '#F1EAFE'], 'galeri' => ['#0369A1', '#E3F1FA'], 'event' => ['#C2410C', '#FDEBDD'], 'contact' => ['#047857', '#E2F5EC'], 'footer' => ['#475569', '#ECEFF3'],
];
/** Pilihan di bawah menu Profil (sama dengan tab di halaman Profil operator). */
const OP_PROFIL_TABS = ['visimisi' => 'Visi dan Misi', 'guru' => 'Tenaga Pengajar', 'about' => 'About dan Beranda', 'sejarah' => 'Sejarah di Beranda'];
const OP_TONE = ['pink' => ['#BE185D', '#FDEAF3'], 'blue' => ['#1D4ED8', '#E8F0FE']];

function op_top(string $page, string $title): void
{
    $u = operator_user();
    [$ac, $tint] = $page === 'dashboard' ? (OP_TONE[$u['warna']] ?? OP_TONE['pink']) : (OP_ACCENT[$page] ?? OP_ACCENT['profil']);
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($title) ?> · Operator <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/operator.css')) ?>">
<style>:root{--ac:<?= $ac ?>;--tint:<?= $tint ?>}</style>
</head>
<body data-page="<?= e($page) ?>">
<div class="app">
  <aside class="sb">
    <div class="brand"><b><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="<?= OP_MENU['minat'][2] ?>"/></svg></b><?= e(SITE_NAME) ?></div>
    <nav aria-label="Menu operator" style="display:contents">
      <?php foreach (OP_MENU as $k => [$label, $file, $d]): ?>
        <?php if ($k === 'minat') continue; ?>
        <a href="<?= e(url('operator/' . $file)) ?>"<?= $k === $page ? ' class="on" aria-current="page"' : '' ?>><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $d ?>"/></svg><?= e($label) ?></a>
        <?php if ($k === 'profil' && $page === 'profil'): $tabNow = $_GET['tab'] ?? 'visimisi'; ?>
          <div class="subnav"><?php foreach (OP_PROFIL_TABS as $tk => $tl): ?><a href="<?= e(url('operator/profil.php?tab=' . $tk)) ?>"<?= $tk === $tabNow ? ' aria-current="page"' : '' ?>><?= e($tl) ?></a><?php endforeach; ?></div>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener" style="margin-top:auto"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>Lihat Website</a>
    <a href="<?= e(url('operator/logout.php')) ?>"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M16 8l4 4-4 4M20 12H9"/></svg>Logout</a>
  </aside>
  <main class="mn">
    <div class="top"><span class="crumb">Dashboard<?= $page === 'dashboard' ? '' : ' / ' . e(OP_MENU[$page][0] ?? 'Akun Saya') ?></span><a class="me" href="<?= e(url('operator/akun.php')) ?>" title="Akun saya"><span class="av"><?= e(operator_initials($u['nama'])) ?></span><?= e($u['nama']) ?></a></div>
    <?= flash_html() ?>
<?php
}

function op_bottom(): void
{
    ?>
  </main>
</div>
<script src="<?= e(asset('js/operator.js')) ?>"></script>
</body>
</html>
<?php
}

function op_head(string $t, string $s, string $right = ''): void
{
    echo '<div class="ph1"><div><h1>' . e($t) . '</h1><p>' . e($s) . '</p></div>' . $right . '</div>';
}
