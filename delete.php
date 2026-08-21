<?php
/**
 * Delete Article Handler
 * DevPulse Platform
 */

require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();
verifyCsrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || !$pdo) {
    header('Location: index.php');
    exit;
}

/*
 * Check whether the blog exists and belongs to
 * the currently logged-in user...
 */

$stmt = $pdo->prepare("
    SELECT id
    FROM blogPost
    WHERE id = ? AND user_id = ?
");

$stmt->execute([
    $id,
    currentUserId()
]);

$blog = $stmt->fetch();

if (!$blog) {
    http_response_code(403);
    die('Unauthorized: You cannot delete a story belonging to another author.');
}

/*
 * Delete only the authenticated user's own blog.
 */

$stmt = $pdo->prepare("
    DELETE FROM blogPost
    WHERE id = ? AND user_id = ?
");

$stmt->execute([
    $id,
    currentUserId()
]);

header('Location: my-blogs.php?deleted=1');
exit;