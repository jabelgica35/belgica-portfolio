<?php
/** Shared admin layout (top). Set $page_title and $active before including. */
$page_title = $page_title ?? 'Dashboard';
$active     = $active ?? '';
$nav = [
    'dashboard'  => ['dashboard.php',            'Dashboard'],
    'personal'   => ['manage_personal_info.php', 'Personal Info'],
    'skills'     => ['manage_skills.php',        'Skills'],
    'experience' => ['manage_experience.php',    'Experience'],
    'projects'   => ['manage_projects.php',      'Projects'],
];
$icons = [
    'dashboard'  => '<path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/>',
    'personal'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
    'skills'     => '<path d="M5 20V10M12 20V4M19 20v-7"/>',
    'experience' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3"/>',
    'projects'   => '<path d="M3 6h6l2 2h10v11H3z"/>',
    'external'   => '<path d="M14 4h6v6M20 4l-9 9M19 14v6H4V5h6"/>',
    'logout'     => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
];
function icon(string $name): string
{
    global $icons;
    return '<svg class="icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$name] ?? '') . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | Portfolio Admin</title>
    <link rel="stylesheet" href="admin_style.css?v=<?= filemtime(__DIR__ . '/../admin_style.css') ?>">
</head>
<body>
<div class="admin-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <span class="brand-logo">P</span>
            <span>Portfolio<b>Admin</b></span>
        </div>
        <nav class="side-nav">
            <?php foreach ($nav as $key => [$href, $label]): ?>
                <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>">
                    <span class="nav-icon"><?= icon($key) ?></span><?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="side-footer">
            <a href="../index.php" target="_blank"><span class="nav-icon"><?= icon('external') ?></span>View Portfolio</a>
            <a href="logout.php" class="logout"><span class="nav-icon"><?= icon('logout') ?></span>Log out</a>
        </div>
    </aside>
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <main class="main">
        <header class="topbar">
            <button class="menu-btn" onclick="toggleSidebar()" aria-label="Toggle menu">☰</button>
            <h1><?= e($page_title) ?></h1>
            <div class="user-chip"><?= e($_SESSION['admin_username'] ?? 'Admin') ?></div>
        </header>
        <section class="content">
            <?php show_flash(); ?>
