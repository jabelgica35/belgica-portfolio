<?php
require_once __DIR__ . '/includes/auth.php';

// Already logged in? Go straight to the dashboard.
if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

// First run: no admin yet -> send to registration.
$count = $pdo->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'];
$can_register = ((int)$count === 0);

$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf('login.php');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        set_flash('error', 'Username and password are required.');
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);              // prevent session fixation
            $_SESSION['admin_id']       = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            set_flash('success', 'Welcome back, ' . $user['username'] . '!');
            redirect('dashboard.php');
        }
        set_flash('error', 'Invalid username or password.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio</title>
    <link rel="stylesheet" href="admin_style.css?v=<?= filemtime(__DIR__ . '/admin_style.css') ?>">
</head>
<body class="auth-page">
<div class="auth-card">
    <div class="brand center"><span class="brand-logo">P</span><span>Portfolio<b>Admin</b></span></div>
    <h2>Sign in</h2>
    <p class="muted">Manage your portfolio content.</p>
    <?php show_flash(); ?>
    <form method="post" action="login.php" novalidate>
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <?php if ($can_register): ?>
        <p class="auth-switch">No admin account yet? <a href="register.php">Create one</a></p>
    <?php endif; ?>
    <p class="auth-switch"><a href="../index.php">← Back to portfolio</a></p>
</div>
</body>
</html>
