<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$tab = $_GET['tab'] ?? 'visimisi';
$tabs = ['visimisi' => 'Visi dan Misi', 'guru' => 'Tenaga Pengajar', 'about' => 'About dan Beranda', 'sejarah' => 'Sejarah di Beranda'];
if (!isset($tabs[$tab])) $tab = 'visimisi';
$vm = [['title' => 'Visi', 'fields' => [['key' => 'visi', 'label' => 'Isi visi', 'type' => 'textarea', 'ph' => '[isi visi sekolah]']]],
       ['title' => 'Misi', 'fields' => array_map(fn($i) => ['key' => "misi$i", 'label' => "Misi $i", 'ph' => "[isi misi $i]"], [1, 2, 3, 4])]];
$ab = [['title' => 'Teks', 'fields' => [['key' => 'about_text', 'label' => 'Cerita tentang sekolah (halaman About Us)', 'type' => 'textarea', 'rows' => 6], ['key' => 'tentang_text', 'label' => 'Deskripsi singkat (bagian Tentang Kami di Beranda)', 'type' => 'textarea']]],
       ['title' => 'Foto', 'fields' => [['key' => 'foto_tk', 'label' => 'Foto TK Pembina (latar utama Beranda dan About Us)', 'type' => 'image'], ['key' => 'foto_gedung', 'label' => 'Foto gedung sekolah', 'type' => 'image']]]];
$sj = [['fields' => [['key' => 'sejarah_intro', 'label' => 'Cerita singkat sejarah (teks di atas garis waktu)', 'type' => 'textarea']]]];
$guru = ['table' => 'guru', 'title' => 'Daftar guru', 'singular' => 'guru', 'order' => 'id ASC', 'meta' => ['jabatan'],
    'fields' => [['name' => 'nama', 'label' => 'Nama guru', 'type' => 'text', 'required' => true], ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text'], ['name' => 'foto', 'label' => 'Foto guru', 'type' => 'image']]];
$sejarah = ['table' => 'sejarah', 'title' => 'Peristiwa', 'singular' => 'peristiwa', 'order' => 'tahun ASC, id ASC',
    'fields' => [['name' => 'tahun', 'label' => 'Tahun', 'type' => 'text', 'required' => true, 'placeholder' => '1964'], ['name' => 'peristiwa', 'label' => 'Peristiwa penting', 'type' => 'textarea'], ['name' => 'foto', 'label' => 'Foto', 'type' => 'image']]];
if ($tab === 'visimisi') settings_handle('vm', $vm);
if ($tab === 'about') settings_handle('ab', $ab);
if ($tab === 'guru') crud_handle($guru, 'guru');
if ($tab === 'sejarah') { settings_handle('sj', $sj); crud_handle($sejarah, 'sejarah'); }
op_top('profil', 'Kelola Profil');
op_head('Kelola Profil', 'Ubah isi halaman Profil dan bagian Beranda yang dilihat pengunjung.');
echo '<div class="tabs">'; foreach ($tabs as $k => $l) echo '<a href="?tab=' . $k . '"' . ($k === $tab ? ' aria-current="page"' : '') . '>' . e($l) . '</a>'; echo '</div>';
if ($tab === 'visimisi') settings_render('vm', $vm);
if ($tab === 'guru') crud_render($guru, 'guru');
if ($tab === 'about') settings_render('ab', $ab);
if ($tab === 'sejarah') { settings_render('sj', $sj, 'Simpan cerita'); echo '<div style="margin-top:22px"></div>'; crud_render($sejarah, 'sejarah'); }
op_bottom();
