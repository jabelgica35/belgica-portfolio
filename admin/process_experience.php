<?php
/**
 * Handles Experience/Education create / update / delete.
 * 1. Session check  2. Validation  3. Prepared statements  4. Redirect + flash
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
$back = 'manage_experience.php';
require_post($back);
verify_csrf($back);

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['id'] ?? 0);

function valid_date(string $d): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d;
}

try {
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM experience WHERE id = ?');
        $stmt->execute([$id]);
        set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Entry deleted.' : 'Entry not found.');
        redirect($back);
    }

    if ($action !== 'create' && $action !== 'update') {
        set_flash('error', 'Unknown action.');
        redirect($back);
    }

    // ---- Validation ----
    $type         = $_POST['type'] ?? '';
    $title        = trim($_POST['title'] ?? '');
    $organization = trim($_POST['organization'] ?? '');
    $location     = trim($_POST['location'] ?? '');
    $start_date   = trim($_POST['start_date'] ?? '');
    $is_current   = !empty($_POST['is_current']);
    $end_date     = $is_current ? null : trim($_POST['end_date'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    if ($end_date === '') $end_date = null;

    $errors = [];
    if (!in_array($type, ['work', 'education'], true))            $errors[] = 'Please choose Work or Education.';
    if ($title === '' || mb_strlen($title) > 150)                  $errors[] = 'Position/Degree is required (max 150 characters).';
    if ($organization === '' || mb_strlen($organization) > 150)    $errors[] = 'Company/School is required (max 150 characters).';
    if (!valid_date($start_date))                                  $errors[] = 'A valid start date is required.';
    if ($end_date !== null && !valid_date($end_date))              $errors[] = 'End date is not valid.';
    if (!$errors && $end_date !== null && $end_date < $start_date) $errors[] = 'End date cannot be earlier than the start date.';

    $form = 'experience_form.php' . ($action === 'update' ? '?id=' . $id : '');
    if ($errors) {
        $_SESSION['old'] = compact('type', 'title', 'organization', 'location', 'start_date', 'description')
                         + ['end_date' => $end_date ?? '', 'is_current' => $is_current];
        set_flash('error', implode(' ', $errors));
        redirect($form);
    }

    if ($action === 'create') {
        $stmt = $pdo->prepare('INSERT INTO experience (type, title, organization, location, start_date, end_date, description)
                                VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$type, $title, $organization, $location, $start_date, $end_date, $description]);
        set_flash('success', 'Entry added.');
    } else {
        $stmt = $pdo->prepare('UPDATE experience SET type=?, title=?, organization=?, location=?, start_date=?, end_date=?, description=?
                                WHERE id=?');
        $stmt->execute([$type, $title, $organization, $location, $start_date, $end_date, $description, $id]);
        set_flash('success', 'Entry updated.');
    }
} catch (PDOException $e) {
    set_flash('error', 'Database error: the entry could not be saved.');
}
redirect($back);
