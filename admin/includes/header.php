<?php
/** Shared admin layout (top). Set $page_title and $active before including. */
$page_title = $page_title ?? 'Dashboard';
$active     = $active ?? '';
$nav = [
    'dashboard'  => ['dashboard.php',            '🏠', 'Dashboard'],
    'personal'   => ['manage_personal_info.php', '👤', 'Personal Info'],
    'skills'     => ['manage_skills.php',        '⚡', 'Skills'],
    'experience' => ['manage_experience.php',    '🎓', 'Experience'],
    'projects'   => ['manage_projects.php',      '📁', 'Projects'],
];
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
            <?php foreach ($nav as $key => [$href, $icon, $label]): ?>
                <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>">
                    <span class="nav-icon"><?= $icon ?></span><?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="side-footer">
            <a href="../index.php" target="_blank">🌐 View Portfolio</a>
            <a href="logout.php" class="logout">⏻ Logout</a>
        </div>
    </aside>
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <main class="main">
        <header class="topbar">
            <button class="menu-btn" onclick="toggleSidebar()" aria-label="Toggle menu">☰</button>
            <h1><?= e($page_title) ?></h1>
            <div class="user-chip">👤 <?= e($_SESSION['admin_username'] ?? 'Admin') ?></div>
        </header>
        <section class="content">
            <?php show_flash(); ?>
