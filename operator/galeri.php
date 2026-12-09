<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$cfg = ['table' => 'galeri', 'title' => 'Daftar foto', 'singular' => 'foto', 'meta' => ['kategori', 'tanggal'],
    'fields' => [['name' => 'nama', 'label' => 'Nama kegiatan', 'type' => 'text', 'required' => true], ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'text'], ['name' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date'],
        ['name' => 'tempat', 'label' => 'Tempat', 'type' => 'text'], ['name' => 'keterangan', 'label' => 'Keterangan kegiatan', 'type' => 'textarea'], ['name' => 'foto', 'label' => 'Foto kegiatan', 'type' => 'image']]];
crud_handle($cfg);
op_top('galeri', 'Kelola Galeri'); op_head('Kelola Galeri', 'Unggah foto, beri nama, lalu tulis keterangannya.');
crud_render($cfg); op_bottom();
