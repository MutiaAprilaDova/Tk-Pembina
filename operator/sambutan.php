<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$g = [['title' => 'Sambutan', 'fields' => [['key' => 'sambutan_nama', 'label' => 'Nama kepala sekolah', 'ph' => '[nama kepala sekolah]'], ['key' => 'sambutan_isi', 'label' => 'Isi sambutan', 'type' => 'textarea', 'rows' => 12, 'ph' => '[isi sambutan kepala sekolah]']]],
      ['title' => 'Foto', 'fields' => [['key' => 'foto_kepsek', 'label' => 'Foto kepala sekolah', 'type' => 'image']]]];
settings_handle('sb', $g);
op_top('sambutan', 'Sambutan Kepala Sekolah');
op_head('Sambutan Kepala Sekolah', 'Tulis pesan hangat untuk keluarga ' . SITE_NAME . '.');
settings_render('sb', $g, 'Simpan Sambutan');
op_bottom();
