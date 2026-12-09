<?php
/** Pengecekan login operator (session). */
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';

function operator_user(): ?array { return $_SESSION['operator'] ?? null; }
function require_login(): void { if (!operator_user()) redirect(url('operator/login.php')); }
function operator_initials(string $n): string
{
    $parts = preg_split('/\s+/', trim(str_replace('.', '. ', $n))) ?: [];
    return strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
}
