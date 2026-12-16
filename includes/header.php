<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/ui.php';

$pageTitle = isset($title) &&$title !== ''
    ? $title . ' - ' . (defined('SITE_NAME') ? SITE_NAME : 'TK Pembina')
    : (defined('SITE_NAME') ? SITE_NAME : 'TK Pembina');
$currentNav =$nav ?? '';
$bodyTheme =$theme ?? 'home';

$profilPages = ['profil', 'sambutan', 'visi-misi', 'tenaga', 'about'];
$isProfilActive = in_array($currentNav, $profilPages, true);$ver = '20261216j';
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?= e($bodyTheme) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&family=Bubblegum+Sans&family=Caveat:wght@700&family=Chewy&family=Fredoka:wght@600;700&family=Gochi+Hand&family=Lilita+One&family=Mali:wght@700&family=Nunito:wght@600;700;800&family=Pacifico&family=Patrick+Hand&family=Sniglet:wght@800&family=Titan+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css?v=' . $ver)) ?>">
  <?php if (is_file(dirname(__DIR__) . '/assets/css/anim.css')): ?>
  <link rel="stylesheet" href="<?= e(url('assets/css/anim.css?v=' . $ver)) ?>">
  <?php endif; ?>
  <script src="<?= e(url('assets/js/app.js?v=' . $ver)) ?>" defer></script>
  <?php if ($currentNav === 'kontak'): ?>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous" defer></script>
  <script src="<?= e(url('assets/js/contact-map.js?v=' . $ver)) ?>" defer></script>
  <?php endif; ?>
</head>
<body data-theme="<?= e($bodyTheme) ?>">
  <header class="nv" id="siteHeader">
    <div class="nvin">
      <a href="<?= e(url('index.php')) ?>" class="nvlogo">
        <span class="nvbadge logo-badge" aria-hidden="true">★</span>
        <span>
          <b><?= e(defined('SITE_NAME') ? SITE_NAME : 'TK Pembina') ?></b>
          <small>Belajar · Bermain · Bertumbuh</small>
        </span>
      </a>

      <button type="button" class="nvt" id="navToggle" aria-expanded="false" aria-controls="mainNavLinks">
        Menu
      </button>

      <nav class="nvl" id="mainNavLinks" aria-label="Navigasi Utama">
        <a href="<?= e(url('index.php')) ?>" class="<?= $currentNav === 'beranda' ? 'on' : '' ?>">Beranda</a>

        <div class="navdrop" id="profilDropdown" data-dropdown>
          <button
            type="button"
            id="profilDropdownBtn"
            class="navdrop-toggle <?= $isProfilActive ? 'on' : '' ?>"
            aria-expanded="false"
            aria-haspopup="menu"
          >
            <span>Profil</span>
            <span class="drop-arrow" aria-hidden="true">▾</span>
          </button>

          <div class="navdrop-menu" id="profilDropdownMenu" role="menu">
            <a role="menuitem" href="<?= e(url('profil.php')) ?>">Semua bagian Profil</a>
            <a role="menuitem" href="<?= e(url('sambutan.php')) ?>">Sambutan Kepala Sekolah</a>
            <a role="menuitem" href="<?= e(url('visi-misi.php')) ?>">Visi dan Misi</a>
            <a role="menuitem" href="<?= e(url('tenaga.php')) ?>">Tenaga Pengajar</a>
            <a role="menuitem" href="<?= e(url('about.php')) ?>">About Us</a>
          </div>
        </div>

        <a href="<?= e(url('program.php')) ?>" class="<?= $currentNav === 'program' ? 'on' : '' ?>">Program</a>
        <a href="<?= e(url('artikel.php')) ?>" class="<?= $currentNav === 'artikel' ? 'on' : '' ?>">Artikel</a>
        <a href="<?= e(url('galeri.php')) ?>" class="<?= $currentNav === 'galeri' ? 'on' : '' ?>">Galeri</a>
        <a href="<?= e(url('event.php')) ?>" class="<?= $currentNav === 'event' ? 'on' : '' ?>">Event</a>
        <a href="<?= e(url('kontak.php')) ?>" class="<?= $currentNav === 'kontak' ? 'on' : '' ?>">Kontak</a>
      </nav>
    </div>
  </header>
  <main>