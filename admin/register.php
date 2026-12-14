<?php
/**
 * Admin registration.
 * Open only while the users table is empty (first-time setup) OR when an
 * admin is already logged in (to add another admin). This keeps strangers
 * from creating accounts on a live site.
 */
require_once __DIR__ . '/includes/auth.php';

$count     = (int)$pdo->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'];
$logged_in = !empty($_SESSION['admin_id']);

if ($count > 0 && !$logged_in) {
    set_flash('error', 'Registration is closed. Please log in.');
    redirect('login.php');
}

$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf('register.php');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $errors = [];
    if (!preg_match('/^[A-Za-z0-9_]{4,50}$/', $username)) {
        $errors[] = 'Username must be 4-50 characters (letters, numbers, underscore).';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch() !== false) {
            $errors[] = 'That username is already taken.';
        }
    }

    if ($errors) {
        set_flash('error', implode(' ', $errors));
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
        $stmt->execute([$username, $hash]);

        set_flash('success', 'Admin account "' . $username . '" created.' . ($logged_in ? '' : ' You can now log in.'));
        redirect($logged_in ? 'dashboard.php' : 'login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin | Portfolio</title>
    <link rel="stylesheet" href="admin_style.css?v=<?= filemtime(__DIR__ . '/admin_style.css') ?>">
</head>
<body class="auth-page">
<div class="auth-card">
    <div class="brand center"><span class="brand-logo">P</span><span>Portfolio<b>Admin</b></span></div>
    <h2>Create admin account</h2>
    <p class="muted"><?= $logged_in ? 'Add another administrator.' : 'First-time setup. Registration closes after this account.' ?></p>
    <?php show_flash(); ?>
    <form method="post" action="register.php" novalidate>
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required minlength="4" maxlength="50">
        <label for="password">Password <small>(min. 8 characters)</small></label>
        <input type="password" id="password" name="password" required minlength="8">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>
    <p class="auth-switch"><a href="<?= $logged_in ? 'dashboard.php' : 'login.php' ?>">← Back</a></p>
</div>
</body>
</html>
