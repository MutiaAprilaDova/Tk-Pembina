<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$link = fn(string $col, int $n) => array_merge(...array_map(fn($i) => [['key' => "footer_{$col}_t$i", 'label' => "Tautan $i: tulisan", 'ph' => '[tautan]'], ['key' => "footer_{$col}_url$i", 'label' => "Tautan $i: alamat (URL)", 'ph' => '#']], range(1, $n)));
$g = [
    ['title' => 'Kartu biru (kolom email)', 'fields' => [['key' => 'footer_email_ph', 'label' => 'Placeholder email', 'ph' => '[placeholder email]'], ['key' => 'footer_btn', 'label' => 'Teks tombol', 'ph' => '[teks tombol]'], ['key' => 'footer_support', 'label' => 'Teks pendukung', 'type' => 'textarea', 'rows' => 2, 'ph' => '[teks pendukung]']]],
    ['title' => 'Informasi sekolah', 'fields' => [['key' => 'footer_desc', 'label' => 'Deskripsi singkat', 'type' => 'textarea', 'ph' => '[deskripsi singkat sekolah]'], ['key' => 'footer_copy', 'label' => 'Hak cipta', 'ph' => '[hak cipta]']]],
    ['title' => 'Media sosial (alamat URL)', 'fields' => [['key' => 'footer_facebook', 'label' => 'Facebook'], ['key' => 'footer_instagram', 'label' => 'Instagram'], ['key' => 'footer_youtube', 'label' => 'YouTube'], ['key' => 'footer_x', 'label' => 'X']]],
    ['title' => 'Kolom tautan 1', 'fields' => array_merge([['key' => 'footer_col1', 'label' => 'Judul kolom', 'ph' => '[judul kolom 1]']], $link('c1', 4))],
    ['title' => 'Kolom tautan 2', 'fields' => array_merge([['key' => 'footer_col2', 'label' => 'Judul kolom', 'ph' => '[judul kolom 2]']], $link('c2', 4))],
    ['title' => 'Kolom tautan 3', 'fields' => array_merge([['key' => 'footer_col3', 'label' => 'Judul kolom', 'ph' => '[judul kolom 3]']], $link('c3', 3))],
    ['title' => 'Tautan baris bawah', 'fields' => $link('b', 4)],
];
settings_handle('ft', $g);
op_top('footer', 'Footer Website'); op_head('Footer Website', 'Atur kartu ajakan, informasi sekolah, dan tautan di bagian bawah setiap halaman. Kontak (telepon, email, alamat) diatur di menu Contact Us.');
settings_render('ft', $g, 'Simpan Footer'); op_bottom();
