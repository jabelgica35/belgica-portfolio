<?php
/**
 * Session, access control, flash messages and CSRF helpers.
 * Include this at the very top of every admin page/script.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require_once __DIR__ . '/../../includes/db.php';

/** Redirect to login.php if there is no active admin session. */
function require_login(): void
{
    if (empty($_SESSION['admin_id'])) {
        set_flash('error', 'Please log in to continue.');
        header('Location: login.php');
        exit;
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Flash messages ---------- */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $icon = $f['type'] === 'success' ? '✔' : '⚠';
        echo '<div class="alert alert-' . e($f['type']) . '" role="alert"><span>' . $icon . '</span> '
            . e($f['message']) . '<button class="alert-close" onclick="this.parentElement.remove()">&times;</button></div>';
    }
}

/* ---------- CSRF protection ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf(string $back): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        set_flash('error', 'Invalid form token. Please try again.');
        redirect($back);
    }
}

/** Only allow POST for processing scripts. */
function require_post(string $back): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect($back);
    }
}

/** Validate an optional URL field; returns '' when empty. */
function clean_url(string $value): ?string
{
    $value = trim($value);
    if ($value === '') return '';
    return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
}
