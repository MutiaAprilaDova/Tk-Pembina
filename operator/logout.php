<?php
require __DIR__ . '/../includes/functions.php';
$_SESSION = []; session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
header('Location: ' . url('operator/login.php')); exit;
