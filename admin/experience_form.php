<?php
/** Add New Entry / Edit Entry form for experience & education. */
require_once __DIR__ . '/includes/auth.php';
require_login();

$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = ['type' => 'work', 'title' => '', 'organization' => '', 'location' => '',
        'start_date' => '', 'end_date' => '', 'description' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM experience WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('error', 'Entry not found.');
        redirect('manage_experience.php');
    }
    $row = $found;
}
if (!empty($_SESSION['old'])) { $row = array_merge($row, $_SESSION['old']); unset($_SESSION['old']); }

$is_current = array_key_exists('is_current', $row)
    ? (bool)$row['is_current']                 // value from a failed submission
    : ($id > 0 && empty($row['end_date']));    // NULL end date = Present
$is_edit    = $id > 0;
$page_title = $is_edit ? 'Edit Entry' : 'Add New Entry';
$active     = 'experience';
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <div class="card-head"><h3><?= $page_title ?></h3><a href="manage_experience.php">← Back to list</a></div>
    <form method="post" action="process_experience.php" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $is_edit ? 'update' : 'create' ?>">
        <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

        <div class="field full">
            <label>Type *</label>
            <div class="radio-group">
                <label class="radio"><input type="radio" name="type" value="work" <?= $row['type'] === 'work' ? 'checked' : '' ?>> 💼 Work</label>
                <label class="radio"><input type="radio" name="type" value="education" <?= $row['type'] === 'education' ? 'checked' : '' ?>> 🎓 Education</label>
            </div>
        </div>
        <div class="field">
            <label for="title">Position / Degree *</label>
            <input type="text" id="title" name="title" maxlength="150" required value="<?= e($row['title']) ?>">
        </div>
        <div class="field">
            <label for="organization">Company / School *</label>
            <input type="text" id="organization" name="organization" maxlength="150" required value="<?= e($row['organization']) ?>">
        </div>
        <div class="field full">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" maxlength="150" value="<?= e($row['location']) ?>">
        </div>
        <div class="field">
            <label for="start_date">Start Date *</label>
            <input type="date" id="start_date" name="start_date" required value="<?= e($row['start_date']) ?>">
        </div>
        <div class="field">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" value="<?= e($row['end_date']) ?>" <?= $is_current ? 'disabled' : '' ?>>
            <label class="checkbox"><input type="checkbox" id="is_current" name="is_current" value="1" <?= $is_current ? 'checked' : '' ?>
                   onchange="document.getElementById('end_date').disabled = this.checked"> Currently here (Present)</label>
        </div>
        <div class="field full">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= e($row['description']) ?></textarea>
        </div>
        <div class="form-actions full">
            <a href="manage_experience.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $is_edit ? '💾 Update Entry' : '+ Add Entry' ?></button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
