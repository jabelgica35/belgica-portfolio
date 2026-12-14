<?php
/**
 * Handles Project create / update / delete.
 * 1. Session check  2. Validation  3. Prepared statements  4. Redirect + flash
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
$back = 'manage_projects.php';
require_post($back);
verify_csrf($back);

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

try {
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Project deleted.' : 'Project not found.');
        redirect($back);
    }

    if ($action !== 'create' && $action !== 'update') {
        set_flash('error', 'Unknown action.');
        redirect($back);
    }

    // ---- Validation ----
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $tech_stack  = trim($_POST['tech_stack'] ?? '');
    $project_url = trim($_POST['project_url'] ?? '');
    $image_url   = trim($_POST['image_url'] ?? '');

    $errors = [];
    if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Project title is required (max 150 characters).';
    if ($description === '')                      $errors[] = 'Description is required.';
    if (mb_strlen($tech_stack) > 255)             $errors[] = 'Tech stack is too long (max 255 characters).';
    if (clean_url($project_url) === null)         $errors[] = 'Project URL is not valid (include https://).';

    $form = 'project_form.php' . ($action === 'update' ? '?id=' . $id : '');
    if ($errors) {
        $_SESSION['old'] = compact('title', 'description', 'tech_stack', 'project_url', 'image_url');
        set_flash('error', implode(' ', $errors));
        redirect($form);
    }

    if ($action === 'create') {
        $stmt = $pdo->prepare('INSERT INTO projects (title, description, tech_stack, project_url, image_url) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $description, $tech_stack, $project_url, $image_url]);
        set_flash('success', "Project \"$title\" added.");
    } else {
        $stmt = $pdo->prepare('UPDATE projects SET title=?, description=?, tech_stack=?, project_url=?, image_url=? WHERE id=?');
        $stmt->execute([$title, $description, $tech_stack, $project_url, $image_url, $id]);
        set_flash('success', "Project \"$title\" updated.");
    }
} catch (PDOException $e) {
    set_flash('error', 'Database error: the project could not be saved.');
}
redirect($back);
