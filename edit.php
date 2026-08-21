<?php
/**
 * Edit Tech Story Page
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || !$pdo) {
    header('Location: index.php');
    exit;
}

// Fetch the existing blog post
$stmt = $pdo->prepare("
    SELECT *
    FROM blogPost
    WHERE id = ?
");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    http_response_code(404);
    die('Story not found.');
}

// Authorization: only the owner can edit the story
if (currentUserId() !== (int)$blog['user_id']) {
    http_response_code(403);
    die('Unauthorized: You cannot edit stories belonging to another author.');
}

$pageTitle = 'Edit Story - ' . $blog['title'];

$errors = [];

$title = $blog['title'];
$content = $blog['content'];
$coverImage = $blog['cover_image'];
$coverImageUrl = '';

// Only show the existing image in the URL field if it is actually a URL
if (
    !empty($coverImage) &&
    filter_var($coverImage, FILTER_VALIDATE_URL)
) {
    $coverImageUrl = $coverImage;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $coverImageUrl = trim($_POST['cover_image_url'] ?? '');

    // Keep the existing image unless a new image is provided
    $imagePath = $coverImage;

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

    /*
     * Handle new cover image upload
     */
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

                $errors[] =
                    'Invalid image file. Allowed: JPG, PNG, WEBP, GIF.';

            } elseif ($_FILES['cover_file']['size'] > 5 * 1024 * 1024) {

                $errors[] =
                    'Cover image must be smaller than 5 MB.';

            } else {

                $uploadsDir = __DIR__ . '/uploads/';

                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }

                $newFileName =
                    uniqid('cover_', true) . '.' . $fileExtension;

                $destination =
                    $uploadsDir . $newFileName;

                if (
                    move_uploaded_file(
                        $fileTmpPath,
                        $destination
                    )
                ) {

                    $imagePath =
                        'uploads/' . $newFileName;

                } else {

                    $errors[] =
                        'Failed to upload the new cover image.';
                }
            }

        } else {

            $errors[] =
                'There was a problem uploading the cover image.';
        }

    /*
     * Use URL when no new file was uploaded
     */
    } elseif (!empty($coverImageUrl)) {

        if (!filter_var($coverImageUrl, FILTER_VALIDATE_URL)) {

            $errors[] =
                'Please enter a valid cover image URL.';

        } else {

            $imagePath = $coverImageUrl;
        }
    }

    /*
     * Update the blog post
     *
     * The WHERE clause checks both:
     * - blog ID
     * - current user's ID
     *
     * This provides server-side ownership protection.
     */
    if (empty($errors) && $pdo) {

        try {

            $stmt = $pdo->prepare("
                UPDATE blogPost
                SET
                    title = ?,
                    content = ?,
                    cover_image = ?,
                    updated_at = NOW()
                WHERE id = ?
                AND user_id = ?
            ");

            $stmt->execute([
                $title,
                $content,
                $imagePath,
                $id,
                currentUserId()
            ]);

            if ($stmt->rowCount() === 0) {
                /*
                 * The post may already contain the same values,
                 * or ownership may have changed.
                 */
                $verifyStmt = $pdo->prepare("
                    SELECT id
                    FROM blogPost
                    WHERE id = ?
                    AND user_id = ?
                ");

                $verifyStmt->execute([
                    $id,
                    currentUserId()
                ]);

                if (!$verifyStmt->fetch()) {
                    http_response_code(403);
                    die(
                        'Unauthorized: You cannot edit this story.'
                    );
                }
            }

            header('Location: blog.php?id=' . $id);
            exit;

        } catch (PDOException $e) {

            $errors[] =
                'Something went wrong while updating your story. Please try again.';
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

        <h1>Edit tech story.</h1>

        <p style="color: var(--muted); margin-bottom: 25px;">
            Update your technical story and keep your readers informed.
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
            action="edit.php?id=<?= (int)$id ?>"
            enctype="multipart/form-data"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">

                <label for="title">
                    Title
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($title) ?>"
                    maxlength="255"
                    required
                    autofocus
                >

            </div>

            <?php if (!empty($coverImage)): ?>

                <div class="form-group">

                    <label>
                        Current Cover Image
                    </label>

                    <div
                        style="
                            height: 140px;
                            overflow: hidden;
                            border-radius: 8px;
                            border: 1px solid var(--line);
                        "
                    >

                        <img
                            src="<?= e($coverImage) ?>"
                            alt="<?= e($title) ?>"
                            style="
                                width: 100%;
                                height: 100%;
                                object-fit: cover;
                            "
                        >

                    </div>

                </div>

            <?php endif; ?>

            <div class="form-group">

                <label for="cover_file">
                    Upload New Cover Image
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

                <label for="content">
                    Story Content
                </label>

                <textarea
                    id="content"
                    name="content"
                    required
                ><?= e($content) ?></textarea>

            </div>

            <div class="editor-actions">

                <button
                    type="submit"
                    class="primary-btn"
                >
                    Save changes
                </button>

                <a
                    class="secondary-btn"
                    href="blog.php?id=<?= (int)$id ?>"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>