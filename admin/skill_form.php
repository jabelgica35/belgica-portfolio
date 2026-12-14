<?php
/** Add New Skill / Edit Skill form (edit when ?id= is present). */
require_once __DIR__ . '/includes/auth.php';
require_login();

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$skill = ['skill_name' => '', 'category' => '', 'proficiency' => 50];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM skills WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('error', 'Skill not found.');
        redirect('manage_skills.php');
    }
    $skill = $found;
}
if (!empty($_SESSION['old'])) { $skill = array_merge($skill, $_SESSION['old']); unset($_SESSION['old']); }

$is_edit    = $id > 0;
$page_title = $is_edit ? 'Edit Skill' : 'Add New Skill';
$active     = 'skills';
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <div class="card-head"><h3><?= $page_title ?></h3><a href="manage_skills.php">← Back to skills</a></div>
    <form method="post" action="process_skill.php" class="form-grid one">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $is_edit ? 'update' : 'create' ?>">
        <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

        <div class="field">
            <label for="skill_name">Skill Name *</label>
            <input type="text" id="skill_name" name="skill_name" maxlength="100" required value="<?= e($skill['skill_name']) ?>">
        </div>
        <div class="field">
            <label for="category">Category *</label>
            <input type="text" id="category" name="category" maxlength="50" required list="cat-list"
                   value="<?= e($skill['category']) ?>" placeholder="e.g. Frontend, Backend, Database">
            <datalist id="cat-list">
                <option value="Frontend"><option value="Backend"><option value="Database">
                <option value="Mobile"><option value="AI"><option value="Tools"><option value="Soft Skills">
            </datalist>
        </div>
        <div class="field">
            <label for="proficiency">Proficiency (1–100) *: <output id="prof-out"><?= (int)$skill['proficiency'] ?></output>%</label>
            <input type="range" id="proficiency" name="proficiency" min="1" max="100" required
                   value="<?= (int)$skill['proficiency'] ?>" oninput="document.getElementById('prof-out').value = this.value">
        </div>
        <div class="form-actions">
            <a href="manage_skills.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $is_edit ? '💾 Update Skill' : '+ Add Skill' ?></button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
