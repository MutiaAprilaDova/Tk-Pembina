<?php
require __DIR__ . '/includes/layout.php'; require __DIR__ . '/includes/crud.php';
$cfg = ['table' => 'acara', 'title' => 'Daftar event', 'singular' => 'event', 'order' => 'tanggal ASC, id ASC', 'meta' => ['tanggal', 'tempat'],
    'fields' => [['name' => 'nama', 'label' => 'Nama kegiatan', 'type' => 'text', 'required' => true], ['name' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date', 'required' => true], ['name' => 'jam', 'label' => 'Jam', 'type' => 'text', 'placeholder' => '08.00 - 10.00'],
        ['name' => 'tempat', 'label' => 'Tempat', 'type' => 'text'], ['name' => 'keterangan', 'label' => 'Keterangan acara', 'type' => 'textarea'], ['name' => 'foto', 'label' => 'Foto', 'type' => 'image']]];
crud_handle($cfg);
op_top('event', 'Kelola Event'); op_head('Kelola Event', 'Jadwalkan acara sekolah.');
crud_render($cfg); op_bottom();
