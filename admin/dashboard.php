<?php
require_once __DIR__ . '/includes/auth.php';
require_login(); // Access control: must be first

$counts = [];
foreach (['skills', 'experience', 'projects', 'users'] as $t) {
    $counts[$t] = (int)$pdo->query("SELECT COUNT(*) AS c FROM \"$t\"")->fetch()['c'];
}
$info = $pdo->query('SELECT full_name, title, updated_at FROM personal_info ORDER BY id LIMIT 1')->fetch();
$recent_projects = $pdo->query('SELECT title, created_at FROM projects ORDER BY created_at DESC LIMIT 5')->fetchAll();

$page_title = 'Dashboard';
$active     = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="welcome card">
    <div>
        <h2>Hello, <?= e($_SESSION['admin_username']) ?> 👋</h2>
        <p class="muted">Everything you change here appears immediately on your public portfolio.</p>
    </div>
    <a href="../index.php" target="_blank" class="btn btn-outline">View live site ↗</a>
</div>

<div class="stats-grid">
    <a href="manage_personal_info.php" class="stat-card c1">
        <span class="stat-icon">👤</span>
        <div><h3>Personal Info</h3><p><?= $info ? e($info['full_name']) : 'Not set' ?></p><small>Edit only</small></div>
    </a>
    <a href="manage_skills.php" class="stat-card c2">
        <span class="stat-icon">⚡</span>
        <div><h3><?= $counts['skills'] ?></h3><p>Skills</p><small>View · Add · Edit · Delete</small></div>
    </a>
    <a href="manage_experience.php" class="stat-card c3">
        <span class="stat-icon">🎓</span>
        <div><h3><?= $counts['experience'] ?></h3><p>Experience / Education</p><small>View · Add · Edit · Delete</small></div>
    </a>
    <a href="manage_projects.php" class="stat-card c4">
        <span class="stat-icon">📁</span>
        <div><h3><?= $counts['projects'] ?></h3><p>Projects</p><small>View · Add · Edit · Delete</small></div>
    </a>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-head"><h3>Quick actions</h3></div>
        <div class="quick-actions">
            <a class="btn btn-primary" href="skill_form.php">+ Add Skill</a>
            <a class="btn btn-primary" href="experience_form.php">+ Add Experience</a>
            <a class="btn btn-primary" href="project_form.php">+ Add Project</a>
            <a class="btn btn-outline" href="manage_personal_info.php">Edit Personal Info</a>
            <a class="btn btn-outline" href="register.php">+ Add Admin (<?= $counts['users'] ?>)</a>
        </div>
    </div>
    <div class="card">
        <div class="card-head"><h3>Recent projects</h3><a href="manage_projects.php">See all</a></div>
        <ul class="recent-list">
            <?php if (count($recent_projects) === 0): ?>
                <li class="muted">No projects yet.</li>
            <?php endif; ?>
            <?php foreach ($recent_projects as $p): ?>
                <li><span><?= e($p['title']) ?></span><small><?= date('M d, Y', strtotime($p['created_at'])) ?></small></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
