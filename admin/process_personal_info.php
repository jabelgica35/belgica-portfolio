<?php
/**
 * Handles the Personal Info form (Update only).
 * 1. Session check  2. Validation  3. Prepared statement  4. Redirect + flash
 */
require_once __DIR__ . '/includes/auth.php';
require_login();
$back = 'manage_personal_info.php';
require_post($back);
verify_csrf($back);

$data = [
    'full_name'     => trim($_POST['full_name'] ?? ''),
    'title'         => trim($_POST['title'] ?? ''),
    'bio'           => trim($_POST['bio'] ?? ''),
    'email'         => trim($_POST['email'] ?? ''),
    'phone'         => trim($_POST['phone'] ?? ''),
    'address'       => trim($_POST['address'] ?? ''),
    'profile_image' => trim($_POST['profile_image'] ?? ''),
    'github_url'    => trim($_POST['github_url'] ?? ''),
    'linkedin_url'  => trim($_POST['linkedin_url'] ?? ''),
    'facebook_url'  => trim($_POST['facebook_url'] ?? ''),
];

// ---- Validation ----
$errors = [];
if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 100) $errors[] = 'Full name is required (max 100 characters).';
if ($data['title'] === '' || mb_strlen($data['title']) > 150)         $errors[] = 'Title is required (max 150 characters).';
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email address is not valid.';
foreach (['github_url' => 'GitHub', 'linkedin_url' => 'LinkedIn', 'facebook_url' => 'Facebook'] as $k => $label) {
    if (clean_url($data[$k]) === null) $errors[] = "$label URL is not valid.";
}

if ($errors) {
    $_SESSION['old'] = $data;
    set_flash('error', implode(' ', $errors));
    redirect($back);
}

// ---- Update the single record (or create it if the table is empty) ----
$row = $pdo->query('SELECT id FROM personal_info ORDER BY id LIMIT 1')->fetch();

if ($row) {
    $stmt = $pdo->prepare(
        'UPDATE personal_info SET full_name=?, title=?, bio=?, email=?, phone=?, address=?,
         profile_image=?, github_url=?, linkedin_url=?, facebook_url=? WHERE id=?'
    );
    $params = [$data['full_name'], $data['title'], $data['bio'], $data['email'], $data['phone'], $data['address'],
        $data['profile_image'], $data['github_url'], $data['linkedin_url'], $data['facebook_url'], $row['id']];
} else {
    $stmt = $pdo->prepare(
        'INSERT INTO personal_info (full_name, title, bio, email, phone, address, profile_image, github_url, linkedin_url, facebook_url)
         VALUES (?,?,?,?,?,?,?,?,?,?)'
    );
    $params = [$data['full_name'], $data['title'], $data['bio'], $data['email'], $data['phone'], $data['address'],
        $data['profile_image'], $data['github_url'], $data['linkedin_url'], $data['facebook_url']];
}

try {
    $stmt->execute($params);
    set_flash('success', 'Personal information updated successfully.');
} catch (PDOException $e) {
    set_flash('error', 'Could not save personal information.');
}
redirect($back);
