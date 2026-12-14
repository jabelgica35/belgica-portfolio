<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$projects = $pdo->query('SELECT * FROM projects ORDER BY created_at DESC, id DESC')->fetchAll();

$page_title = 'Manage Projects';
$active     = 'projects';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>All projects <span class="badge"><?= count($projects) ?></span></h3>
        <a href="project_form.php" class="btn btn-primary">+ Add New Project</a>
    </div>

    <?php if (count($projects) === 0): ?>
        <div class="empty">No projects yet. <a href="project_form.php">Add your first project</a>.</div>
    <?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr><th>Project</th><th>Tech Stack</th><th>Link</th><th>Added</th><th class="actions-col">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($projects as $p): ?>
                <tr>
                    <td data-label="Project">
                        <strong><?= e($p['title']) ?></strong><br>
                        <small class="muted"><?= e(mb_strimwidth($p['description'], 0, 90, '…')) ?></small>
                    </td>
                    <td data-label="Tech Stack">
                        <?php foreach (array_filter(array_map('trim', explode(',', (string)$p['tech_stack']))) as $t): ?>
                            <span class="tag"><?= e($t) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td data-label="Link"><?= $p['project_url'] ? '<a href="' . e($p['project_url']) . '" target="_blank" rel="noopener">Open ↗</a>' : '<span class="muted">—</span>' ?></td>
                    <td data-label="Added"><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                    <td data-label="Actions" class="actions">
                        <a href="project_form.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-edit">✎ Edit</a>
                        <form method="post" action="process_project.php" class="delete-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-delete">🗑 Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
