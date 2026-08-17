<?php
/**
 * Home Page - Technology Feed
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';

$pageTitle = 'Home';

$blogs = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT blogPost.*, user.username
            FROM blogPost
            INNER JOIN user ON blogPost.user_id = user.id
            ORDER BY blogPost.created_at DESC
        ");
        $blogs = $stmt->fetchAll();
    } catch (PDOException $e) {
        $blogs = [];
    }
}

include 'includes/header.php';
?>

<!-- Full Screen Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">An independent space for tech ideas</div>
        <h1>Ideas that advance code.</h1>
        <p>Discover technical insights, experiences, and architectural perspectives from developers who build the web.</p>

        <a class="primary-btn" href="#stories">Start exploring &rarr;</a>
    </div>
</section>


<!-- Stories Grid Section -->
<section class="section" id="stories">
    <div class="section-heading">
        <div>
            <div class="eyebrow">The latest</div>
            <h2>Fresh tech stories</h2>
        </div>
        <p><?= count($blogs) ?> published <?= count($blogs) === 1 ? 'story' : 'stories' ?></p>
    </div>

    <?php if (!$blogs): ?>

        <div class="empty-state">
            <h3>No stories published yet.</h3>
            <p>Be the first developer to share an architectural insight or code tutorial.</p>

            <?php if (isLoggedIn()): ?>
                <a class="primary-btn" href="create.php">Write the first story</a>
            <?php else: ?>
                <a class="primary-btn" href="register.php">Create an account</a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <?php $featured = $blogs[0]; ?>

        <!-- Featured Article Card -->
        <article class="featured">
            <div class="featured-image">
                <?php if (!empty($featured['cover_image'])): ?>
                    <img
                        src="<?= e($featured['cover_image']) ?>"
                        alt="<?= e($featured['title']) ?>"
                    >
                <?php else: ?>
                    <div style="display:grid;place-items:center;height:100%;font-size:3rem;font-weight:700;color:var(--muted);">01</div>
                <?php endif; ?>
            </div>

            <div class="featured-content">
                <div class="category">Featured Tech Article</div>

                <h3><?= e($featured['title']) ?></h3>

                <p>
                    <?= e(mb_strimwidth(strip_tags($featured['content']), 0, 220, '...')) ?>
                </p>

                <p class="meta">
                    By <?= e($featured['username']) ?> &middot;
                    <?= date('M d, Y', strtotime($featured['created_at'])) ?>
                </p>

                <a class="secondary-btn" href="blog.php?id=<?= (int)$featured['id'] ?>">
                    Read article &rarr;
                </a>
            </div>
        </article>

        <!-- Secondary Articles Grid -->
        <?php if (count($blogs) > 1): ?>
            <div class="blog-grid">
                <?php foreach (array_slice($blogs, 1) as $index => $blog): ?>
                    <article class="story-card">
                        <div class="category">
                            Tech Story <?= str_pad((string)($index + 2), 2, '0', STR_PAD_LEFT) ?>
                        </div>

                        <div class="story-image">
                            <?php if (!empty($blog['cover_image'])): ?>
                                <img
                                    src="<?= e($blog['cover_image']) ?>"
                                    alt="<?= e($blog['title']) ?>"
                                >
                            <?php else: ?>
                                <div style="display:grid;place-items:center;height:100%;font-size:2rem;font-weight:700;color:var(--muted);">
                                    <?= str_pad((string)($index + 2), 2, '0', STR_PAD_LEFT) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h3>
                            <a href="blog.php?id=<?= (int)$blog['id'] ?>">
                                <?= e($blog['title']) ?>
                            </a>
                        </h3>

                        <p>
                            <?= e(mb_strimwidth(strip_tags($blog['content']), 0, 120, '...')) ?>
                        </p>

                        <p class="meta">
                            <?= e($blog['username']) ?> &middot;
                            <?= date('M d, Y', strtotime($blog['created_at'])) ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
