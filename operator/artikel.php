<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$cfg = ['table' => 'artikel', 'title' => 'Daftar artikel', 'singular' => 'artikel', 'meta' => ['status', 'kategori', 'tanggal'], 'auto' => ['tanggal' => date('Y-m-d')],
    'fields' => [['name' => 'judul', 'label' => 'Judul', 'type' => 'text', 'required' => true], ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'text'], ['name' => 'penulis', 'label' => 'Penulis', 'type' => 'text'],
        ['name' => 'isi', 'label' => 'Isi artikel', 'type' => 'textarea', 'rows' => 12], ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draf' => 'Draf', 'terbit' => 'Terbit']], ['name' => 'foto', 'label' => 'Foto sampul', 'type' => 'image']]];
crud_handle($cfg);
op_top('artikel', 'Tulis Artikel'); op_head('Tulis Artikel', 'Artikel berstatus "Terbit" langsung tampil di website.');
crud_render($cfg); op_bottom();
