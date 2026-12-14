<?php
/** Add New Project / Edit Project form. */
require_once __DIR__ . '/includes/auth.php';
require_login();

$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['title' => '', 'description' => '', 'tech_stack' => '', 'project_url' => '', 'image_url' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('error', 'Project not found.');
        redirect('manage_projects.php');
    }
    $row = $found;
}
if (!empty($_SESSION['old'])) { $row = array_merge($row, $_SESSION['old']); unset($_SESSION['old']); }

$is_edit    = $id > 0;
$page_title = $is_edit ? 'Edit Project' : 'Add New Project';
$active     = 'projects';
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <div class="card-head"><h3><?= $page_title ?></h3><a href="manage_projects.php">← Back to projects</a></div>
    <form method="post" action="process_project.php" class="form-grid one">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $is_edit ? 'update' : 'create' ?>">
        <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

        <div class="field">
            <label for="title">Project Title *</label>
            <input type="text" id="title" name="title" maxlength="150" required value="<?= e($row['title']) ?>">
        </div>
        <div class="field">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="5" required><?= e($row['description']) ?></textarea>
        </div>
        <div class="field">
            <label for="tech_stack">Tech Stack <small>(comma-separated)</small></label>
            <input type="text" id="tech_stack" name="tech_stack" maxlength="255" value="<?= e($row['tech_stack']) ?>" placeholder="PHP, MySQL, JavaScript">
        </div>
        <div class="field">
            <label for="project_url">Project / Repo URL</label>
            <input type="url" id="project_url" name="project_url" maxlength="255" value="<?= e($row['project_url']) ?>" placeholder="https://github.com/...">
        </div>
        <div class="field">
            <label for="image_url">Image URL / Path</label>
            <input type="text" id="image_url" name="image_url" maxlength="255" value="<?= e($row['image_url']) ?>" placeholder="assets/images/project.png or https://...">
        </div>
        <div class="form-actions">
            <a href="manage_projects.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $is_edit ? '💾 Update Project' : '+ Add Project' ?></button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
