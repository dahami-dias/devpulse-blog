<?php
/**
 * Single Article View Page
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || !$pdo) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT blogPost.*, user.username
    FROM blogPost
    INNER JOIN user ON blogPost.user_id = user.id
    WHERE blogPost.id = ?
");

$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    http_response_code(404);
    $pageTitle = 'Story Not Found';
    include 'includes/header.php';
    ?>
    <div class="blog-page">
        <h1>Story not found.</h1>
        <p>The requested tech article does not exist or was removed.</p>
        <a class="primary-btn" href="index.php">&larr; Back home</a>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

$pageTitle = $blog['title'];
include 'includes/header.php';
?>

<div class="blog-page">
    <div style="margin-bottom: 20px;">
        <a class="secondary-btn" style="padding: 6px 16px; font-size: 0.85rem;" href="index.php">&larr; Back to all stories</a>
    </div>

    <div class="blog-header">
        <div class="category">Tech Article</div>
        <h1><?= e($blog['title']) ?></h1>
        <div class="meta">
            By <strong><?= e($blog['username']) ?></strong> &middot;
            Published <?= date('F j, Y', strtotime($blog['created_at'])) ?>
            <?php if (!empty($blog['updated_at']) && $blog['updated_at'] !== $blog['created_at']): ?>
                &middot; <em>Updated <?= date('M j, Y', strtotime($blog['updated_at'])) ?></em>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($blog['cover_image'])): ?>
        <div class="blog-cover">
            <img
                src="<?= e($blog['cover_image']) ?>"
                alt="<?= e($blog['title']) ?>"
            >
        </div>
    <?php endif; ?>

    <div class="blog-content">
        <?= nl2br(e($blog['content'])) ?>
    </div>

    <?php if (isLoggedIn() && currentUserId() === (int)$blog['user_id']): ?>
        <div class="blog-management">
            <strong>Your story options:</strong>

            <a class="secondary-btn" href="edit.php?id=<?= (int)$blog['id'] ?>">
                Edit Article
            </a>

            <form class="inline-form delete-form" method="POST" action="delete.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$blog['id'] ?>">

                <button class="danger-btn" type="submit">
                    Delete Article
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
