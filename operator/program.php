<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$cfg = ['table' => 'program', 'title' => 'Daftar program', 'singular' => 'program', 'meta' => ['status'],
    'fields' => [['name' => 'nama', 'label' => 'Nama kegiatan', 'type' => 'text', 'required' => true], ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['tampil' => 'Tampil di website', 'draf' => 'Draf', 'arsip' => 'Arsip']], ['name' => 'foto', 'label' => 'Foto kegiatan', 'type' => 'image']]];
crud_handle($cfg);
op_top('program', 'Kelola Program'); op_head('Kelola Program', 'Atur kegiatan belajar yang tampil di website.');
crud_render($cfg); op_bottom();
