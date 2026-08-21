<?php
/**
 * Create Tech Story Page
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle = 'Write a Story';
$errors = [];

$title = '';
$content = '';
$coverImageUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $coverImageUrl = trim($_POST['cover_image_url'] ?? '');
    $imagePath = null;

    // Validate title
    if (empty($title)) {
        $errors[] = 'Title is required.';
    } elseif (strlen($title) < 5) {
        $errors[] = 'Title must be at least 5 characters.';
    }

    // Validate content
    if (empty($content)) {
        $errors[] = 'Story content cannot be empty.';
    } elseif (strlen($content) < 20) {
        $errors[] = 'Story content must be at least 20 characters.';
    }

    // Handle cover image upload
    if (
        isset($_FILES['cover_file']) &&
        $_FILES['cover_file']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['cover_file']['error'] === UPLOAD_ERR_OK) {

            $fileTmpPath = $_FILES['cover_file']['tmp_name'];
            $fileName = $_FILES['cover_file']['name'];

            $fileExtension = strtolower(
                pathinfo($fileName, PATHINFO_EXTENSION)
            );

            $allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'webp',
                'gif'
            ];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $fileMimeType = finfo_file($finfo, $fileTmpPath);
            finfo_close($finfo);

            $allowedMimeTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif'
            ];

            if (
                !in_array($fileExtension, $allowedExtensions, true) ||
                !in_array($fileMimeType, $allowedMimeTypes, true)
            ) {
                $errors[] = 'Invalid image file. Allowed: JPG, PNG, WEBP, GIF.';
            } elseif ($_FILES['cover_file']['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Cover image must be smaller than 5 MB.';
            } else {

                $uploadsDir = __DIR__ . '/uploads/';

                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }

                $newFileName = uniqid('cover_', true) . '.' . $fileExtension;
                $destination = $uploadsDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destination)) {
                    $imagePath = 'uploads/' . $newFileName;
                } else {
                    $errors[] = 'Failed to upload cover image.';
                }
            }
        } else {
            $errors[] = 'There was a problem uploading the cover image.';
        }
    }

    // Use image URL only when no file was uploaded
    if ($imagePath === null && !empty($coverImageUrl)) {

        if (!filter_var($coverImageUrl, FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid cover image URL.';
        } else {
            $imagePath = $coverImageUrl;
        }
    }

    // Save blog post
    if (empty($errors) && $pdo) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO blogPost
                    (user_id, title, content, cover_image, created_at)
                VALUES
                    (?, ?, ?, ?, NOW())
            ");

            $stmt->execute([
                currentUserId(),
                $title,
                $content,
                $imagePath
            ]);

            $newId = $pdo->lastInsertId();

            header('Location: blog.php?id=' . $newId);
            exit;

        } catch (PDOException $e) {
            $errors[] =
                'Something went wrong while publishing your story. Please try again.';
        }
    } elseif (empty($errors) && !$pdo) {
        $errors[] =
            'Unable to connect to the database. Please try again later.';
    }
}

include 'includes/header.php';
?>

<div class="editor-wrapper">
    <div class="editor-card">

        <h1>Write a tech story.</h1>

        <p style="color: var(--muted); margin-bottom: 25px;">
            Share your technical ideas, experiences, and knowledge with the DevPulse community.
        </p>

        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form
            method="POST"
            action="create.php"
            enctype="multipart/form-data"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">
                <label for="title">Title</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($title) ?>"
                    placeholder="e.g. Getting Started with Modern PHP 8 and PDO"
                    maxlength="255"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="cover_file">
                    Cover Image Upload
                    <span style="color: var(--muted);">
                        (Optional)
                    </span>
                </label>

                <input
                    type="file"
                    id="cover_file"
                    name="cover_file"
                    accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                >

                <small style="color: var(--muted);">
                    JPG, PNG, WEBP or GIF. Maximum 5 MB.
                </small>
            </div>

            <div class="form-group">
                <label for="cover_image_url">
                    Or Cover Image URL
                    <span style="color: var(--muted);">
                        (Optional)
                    </span>
                </label>

                <input
                    type="url"
                    id="cover_image_url"
                    name="cover_image_url"
                    value="<?= e($coverImageUrl) ?>"
                    placeholder="https://example.com/image.jpg"
                >
            </div>

            <div class="form-group">
                <label for="content">Story Content</label>

                <textarea
                    id="content"
                    name="content"
                    placeholder="Share your technical insights, code snippets, or architectural thoughts..."
                    required
                ><?= e($content) ?></textarea>
            </div>

            <div class="editor-actions">

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Publish story
                </button>

                <a
                    class="secondary-btn"
                    href="index.php"
                >
                    Cancel
                </a>

            </div>

        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
