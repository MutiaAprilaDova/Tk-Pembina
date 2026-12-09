<?php
/** Menerima email dari kolom langganan di footer. */
require __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    if (!csrf_ok() || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Email tidak valid.', 'err');
    else {
        if (!val('SELECT COUNT(*) FROM langganan WHERE email = ?', [$email])) q('INSERT INTO langganan (email, dibuat) VALUES (?, ?)', [$email, date('Y-m-d H:i:s')]);
        flash('Terima kasih, email Anda sudah tercatat.');
    }
}
redirect(url('index.php'));
