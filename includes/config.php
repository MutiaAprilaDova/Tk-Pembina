<?php
/**
 * Konfigurasi website TK Pembina.
 * Ubah nilai di bawah ini sesuai server Anda (XAMPP / Laragon: biasanya cukup biarkan default).
 */
declare(strict_types=1);

define('SITE_NAME', 'TK Pembina');

// Database MySQL
define('DB_DRIVER', getenv('TK_DB_DRIVER') ?: 'mysql');   // 'mysql' (default) atau 'sqlite' (hanya untuk uji coba)
define('DB_HOST', getenv('TK_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('TK_DB_NAME') ?: 'tk_pembina');
define('DB_USER', getenv('TK_DB_USER') ?: 'root');
define('DB_PASS', getenv('TK_DB_PASS') ?: '');
define('DB_SQLITE', getenv('TK_DB_SQLITE') ?: __DIR__ . '/../database/tk.sqlite');

// Unggah foto
define('UPLOAD_DIR', dirname(__DIR__) . '/assets/uploads/');
define('UPLOAD_MAX_BYTES', 3 * 1024 * 1024);   // 3 MB
