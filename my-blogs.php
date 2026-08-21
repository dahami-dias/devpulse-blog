<?php
/**
 * Author Dashboard Page (My Stories)
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle = 'My Stories';

$blogs = [];
if ($pdo) {
    $stmt = $pdo->prepare("
        SELECT *
        FROM blogPost
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([currentUserId()]);
    $blogs = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<section class="dashboard">
    <div class="section-heading">
        <div>
            <div class="eyebrow">Your writing</div>
            <h2>My Stories</h2>
        </div>
        <a class="primary-btn" href="create.php">+ New story</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert success">Story deleted successfully.</div>
    <?php endif; ?>

    <?php if (!$blogs): ?>
        <div class="empty-state">
            <h3>You haven't published anything yet.</h3>
            <p>Share your first technical article or code snippet with the DevPulse community.</p>
            <a class="primary-btn" href="create.php">Write a story</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="blog-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($blogs as $blog): ?>
                    <tr>
                        <td><strong><?= e($blog['title']) ?></strong></td>
                        <td><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                        <td><?= date('M d, Y', strtotime($blog['updated_at'])) ?></td>
                        <td>
                            <a href="blog.php?id=<?= (int)$blog['id'] ?>" style="text-decoration:underline;">View</a> &middot;
                            <a href="edit.php?id=<?= (int)$blog['id'] ?>" style="text-decoration:underline;">Edit</a> &middot;
                            <form class="inline-form delete-form" method="POST" action="delete.php">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$blog['id'] ?>">
                                <button type="submit" style="border:0;background:none;padding:0;font:inherit;cursor:pointer;text-decoration:underline;color:var(--danger);">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
