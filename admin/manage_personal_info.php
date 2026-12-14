<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$info = $pdo->query('SELECT * FROM personal_info ORDER BY id LIMIT 1')->fetch();
// Keep values the user typed if validation failed
$old  = $_SESSION['old'] ?? null;
unset($_SESSION['old']);
$v = $old ?: ($info ?: []);

$page_title = 'Personal Info';
$active     = 'personal';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Edit personal information</h3>
        <?php if ($info): ?><small class="muted">Last updated: <?= date('M d, Y g:i A', strtotime($info['updated_at'])) ?></small><?php endif; ?>
    </div>
    <form method="post" action="process_personal_info.php" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" maxlength="100" required value="<?= e($v['full_name'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="title">Professional Title *</label>
            <input type="text" id="title" name="title" maxlength="150" required value="<?= e($v['title'] ?? '') ?>" placeholder="e.g. Full-Stack Developer">
        </div>
        <div class="field full">
            <label for="bio">About / Bio</label>
            <textarea id="bio" name="bio" rows="5"><?= e($v['bio'] ?? '') ?></textarea>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?= e($v['email'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" maxlength="30" value="<?= e($v['phone'] ?? '') ?>">
        </div>
        <div class="field full">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" maxlength="200" value="<?= e($v['address'] ?? '') ?>">
        </div>
        <div class="field full">
            <label for="profile_image">Profile Image URL / Path</label>
            <input type="text" id="profile_image" name="profile_image" maxlength="255" value="<?= e($v['profile_image'] ?? '') ?>" placeholder="assets/images/me.jpg or https://...">
        </div>
        <div class="field">
            <label for="github_url">GitHub URL</label>
            <input type="url" id="github_url" name="github_url" maxlength="255" value="<?= e($v['github_url'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="linkedin_url">LinkedIn URL</label>
            <input type="url" id="linkedin_url" name="linkedin_url" maxlength="255" value="<?= e($v['linkedin_url'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="facebook_url">Facebook URL</label>
            <input type="url" id="facebook_url" name="facebook_url" maxlength="255" value="<?= e($v['facebook_url'] ?? '') ?>">
        </div>
        <div class="form-actions full">
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
