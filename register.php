<?php
/**
 * Sign Up Page
 * DevPulse Platform
 */
require_once 'config/database.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Get Started';
$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($username)) {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }

    if (empty($email)) {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors) && $pdo) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM user WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $errors[] = 'Username or Email is already taken.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $insertStmt = $pdo->prepare("
                    INSERT INTO user (username, email, password, role, created_at)
                    VALUES (?, ?, ?, 'user', NOW())
                ");
                $insertStmt->execute([$username, $email, $hashedPassword]);
                $newUserId = $pdo->lastInsertId();

                $_SESSION['user_id'] = $newUserId;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = 'user';

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Something went wrong while creating your account. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="form-card">
        <h1>Join DevPulse.</h1>
        <p style="color: var(--muted); margin-bottom: 25px;">Create an account to share your technical ideas.</p>

        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" placeholder="dahami_dev" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="dahami@devpulse.tech" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
            </div>

            <button type="submit" class="primary-btn" style="width: 100%;">Create account</button>
        </form>

        <p style="margin-top: 25px; font-size: 0.9rem; color: var(--muted); text-align: center;">
            Already have an account? <a href="login.php" style="text-decoration: underline; color: var(--ink); font-weight: 700;">Sign in</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
