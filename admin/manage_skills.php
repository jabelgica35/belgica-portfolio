<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$skills = $pdo->query('SELECT * FROM skills ORDER BY category, proficiency DESC, skill_name')->fetchAll();

$page_title = 'Manage Skills';
$active     = 'skills';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>All skills <span class="badge"><?= count($skills) ?></span></h3>
        <a href="skill_form.php" class="btn btn-primary">+ Add New Skill</a>
    </div>

    <?php if (count($skills) === 0): ?>
        <div class="empty">No skills yet. <a href="skill_form.php">Add your first skill</a>.</div>
    <?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr><th>#</th><th>Skill</th><th>Category</th><th>Proficiency</th><th class="actions-col">Actions</th></tr>
            </thead>
            <tbody>
            <?php $i = 1; foreach ($skills as $s): ?>
                <tr>
                    <td data-label="#"><?= $i++ ?></td>
                    <td data-label="Skill"><strong><?= e($s['skill_name']) ?></strong></td>
                    <td data-label="Category"><span class="tag"><?= e($s['category']) ?></span></td>
                    <td data-label="Proficiency">
                        <div class="progress"><div class="progress-bar" style="width: <?= (int)$s['proficiency'] ?>%"></div></div>
                        <small><?= (int)$s['proficiency'] ?>%</small>
                    </td>
                    <td data-label="Actions" class="actions">
                        <a href="skill_form.php?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-edit">✎ Edit</a>
                        <form method="post" action="process_skill.php" class="delete-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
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
