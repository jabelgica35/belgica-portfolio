<?php
/**
 * Handles Skill create / update / delete.
 * 1. Session check  2. Validation (proficiency 1-100)  3. Prepared statements  4. Redirect + flash
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
$back = 'manage_skills.php';
require_post($back);
verify_csrf($back);

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

try {
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ?');
        $stmt->execute([$id]);
        set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Skill deleted.' : 'Skill not found.');
        redirect($back);
    }

    if ($action !== 'create' && $action !== 'update') {
        set_flash('error', 'Unknown action.');
        redirect($back);
    }

    // ---- Validation ----
    $skill_name  = trim($_POST['skill_name'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $proficiency = filter_var($_POST['proficiency'] ?? '', FILTER_VALIDATE_INT,
                              ['options' => ['min_range' => 1, 'max_range' => 100]]);

    $errors = [];
    if ($skill_name === '' || mb_strlen($skill_name) > 100) $errors[] = 'Skill name is required (max 100 characters).';
    if ($category === '' || mb_strlen($category) > 50)      $errors[] = 'Category is required (max 50 characters).';
    if ($proficiency === false)                              $errors[] = 'Proficiency must be a whole number between 1 and 100.';

    $form = 'skill_form.php' . ($action === 'update' ? '?id=' . $id : '');
    if ($errors) {
        $_SESSION['old'] = compact('skill_name', 'category') + ['proficiency' => (int)($_POST['proficiency'] ?? 50)];
        set_flash('error', implode(' ', $errors));
        redirect($form);
    }

    if ($action === 'create') {
        $stmt = $pdo->prepare('INSERT INTO skills (skill_name, category, proficiency) VALUES (?, ?, ?)');
        $stmt->execute([$skill_name, $category, $proficiency]);
        set_flash('success', "Skill \"$skill_name\" added.");
    } else {
        $stmt = $pdo->prepare('UPDATE skills SET skill_name = ?, category = ?, proficiency = ? WHERE id = ?');
        $stmt->execute([$skill_name, $category, $proficiency, $id]);
        set_flash('success', "Skill \"$skill_name\" updated.");
    }
} catch (PDOException $e) {
    set_flash('error', 'Database error: the skill could not be saved.');
}
redirect($back);
