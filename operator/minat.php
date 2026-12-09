<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$cfg = ['table' => 'minat', 'title' => 'Daftar kegiatan', 'singular' => 'kegiatan',
    'fields' => [['name' => 'nama', 'label' => 'Nama kegiatan', 'type' => 'text', 'required' => true], ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ['name' => 'foto', 'label' => 'Foto kegiatan', 'type' => 'image'], ['name' => 'aktif', 'label' => 'Tampilkan di website', 'type' => 'checkbox']]];
crud_handle($cfg);
op_top('minat', 'Minat dan Bakat'); op_head('Minat dan Bakat', 'Pilih bakat yang ingin ditonjolkan di website.');
crud_render($cfg); op_bottom();
