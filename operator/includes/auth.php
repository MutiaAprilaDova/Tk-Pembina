<?php
/** Pengecekan login operator (session). */
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';

const OPERATOR_SESSION_TIMEOUT = 900;

function operator_user(): ?array
{
    $operator = $_SESSION['operator'] ?? null;
    if (!is_array($operator)) return null;

    $lastActivity = $_SESSION['operator_last_activity'] ?? null;
    if (!is_int($lastActivity) || time() - $lastActivity >= OPERATOR_SESSION_TIMEOUT) {
        unset($_SESSION['operator'], $_SESSION['operator_last_activity']);
        session_regenerate_id(true);
        $_SESSION['operator_session_expired'] = true;
        return null;
    }

    $_SESSION['operator_last_activity'] = time();
    return $operator;
}

function require_login(): void { if (!operator_user()) redirect(url('operator/login.php')); }
function operator_initials(string $n): string
{
    $parts = preg_split('/\s+/', trim(str_replace('.', '. ', $n))) ?: [];
    return strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
}
