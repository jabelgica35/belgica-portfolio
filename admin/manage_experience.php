<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$filter = $_GET['type'] ?? 'all';
if ($filter === 'work' || $filter === 'education') {
    $stmt = $pdo->prepare('SELECT * FROM experience WHERE type = ? ORDER BY (end_date IS NULL) DESC, end_date DESC, start_date DESC');
    $stmt->execute([$filter]);
    $rows = $stmt->fetchAll();
} else {
    $filter = 'all';
    $rows = $pdo->query('SELECT * FROM experience ORDER BY (end_date IS NULL) DESC, end_date DESC, start_date DESC')->fetchAll();
}

function period(array $r): string
{
    $start = date('M Y', strtotime($r['start_date']));
    $end   = $r['end_date'] ? date('M Y', strtotime($r['end_date'])) : 'Present';
    return "$start – $end";
}

$page_title = 'Manage Experience';
$active     = 'experience';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Experience &amp; Education <span class="badge"><?= count($rows) ?></span></h3>
        <a href="experience_form.php" class="btn btn-primary">+ Add New Entry</a>
    </div>
    <div class="filter-tabs">
        <?php foreach (['all' => 'All', 'work' => 'Work', 'education' => 'Education'] as $k => $label): ?>
            <a href="?type=<?= $k ?>" class="<?= $filter === $k ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (count($rows) === 0): ?>
        <div class="empty">No entries yet. <a href="experience_form.php">Add one</a>.</div>
    <?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr><th>Type</th><th>Position / Degree</th><th>Organization</th><th>Period</th><th class="actions-col">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td data-label="Type"><span class="tag <?= $r['type'] === 'work' ? 'tag-work' : 'tag-edu' ?>"><?= $r['type'] === 'work' ? '💼 Work' : '🎓 Education' ?></span></td>
                    <td data-label="Position / Degree"><strong><?= e($r['title']) ?></strong></td>
                    <td data-label="Organization"><?= e($r['organization']) ?><?php if ($r['location']): ?><br><small class="muted"><?= e($r['location']) ?></small><?php endif; ?></td>
                    <td data-label="Period"><?= period($r) ?></td>
                    <td data-label="Actions" class="actions">
                        <a href="experience_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-edit">✎ Edit</a>
                        <form method="post" action="process_experience.php" class="delete-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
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
