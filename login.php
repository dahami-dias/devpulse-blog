<?php
/**
 * Sign In Page
 * DevPulse Platform
 */



require_once 'config/database.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Sign In';
$errors = [];
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($identity)) {
        $errors[] = 'Please enter your username or email address.';
    }

    if (empty($password)) {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors) && $pdo) {

        try {

            $stmt = $pdo->prepare("
                SELECT id, username, email, password, role
                FROM user
                WHERE username = ? OR email = ?
                LIMIT 1
            ");

            $stmt->execute([
                $identity,
                $identity
            ]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {


                /*
                 * Regenerate the session ID after successful login.
                 * This helps prevent session fixation attacks.
                 */


                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php');
                exit;

            } else {


                // Keep the message generic so we don't reveal
                // whether a username or email exists.



                $errors[] = 'Invalid username/email or password.';
            }

        } catch (PDOException $e) {
            $errors[] =
                'Something went wrong while signing you in. Please try again.';
        }
    } elseif (empty($errors) && !$pdo) {

        $errors[] =
            'Unable to connect to the database. Please try again later.';
    }
}

include 'includes/header.php';
?>

<div class="auth-wrapper">

    <div class="form-card">

        <h1>Welcome back.</h1>

        <p style="color: var(--muted); margin-bottom: 25px;">
            Sign in to your DevPulse author account.
        </p>

        <?php if ($errors): ?>

            <div class="alert">

                <?php foreach ($errors as $error): ?>

                    <div><?= e($error) ?></div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">

                <label for="identity">
                    Username or Email
                </label>

                <input
                    type="text"
                    id="identity"
                    name="identity"
                    value="<?= e($identity) ?>"
                    placeholder="username or user email"
                    required
                    autofocus
                >

            </div>

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >

            </div>

            <button
                type="submit"
                class="primary-btn"
                style="width: 100%;"
            >
                Sign in
            </button>

        </form>

        <p
            style="
                margin-top: 25px;
                font-size: 0.9rem;
                color: var(--muted);
                text-align: center;
            "
        >
            Don't have an account?

            <a
                href="register.php"
                style="
                    text-decoration: underline;
                    color: var(--ink);
                    font-weight: 700;
                "
            >
                Get started
            </a>

        </p>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
