<?php
/**
 * Shared Site Header & Navigation Bar
 * DevPulse - Technology Blog Platform
 */
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'DevPulse';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | DevPulse Tech</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">Dev<span>Pulse</span></a>

    <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="main-navigation">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="main-nav" id="main-navigation">
        <a href="index.php">Home</a>
        <a href="index.php#stories">Explore</a>

        <?php if (isLoggedIn()): ?>
            <a href="my-blogs.php">My Stories</a>
            <a href="create.php" class="nav-write">+ Write</a>
            <span class="nav-user">Hi, <?= e($_SESSION['username'] ?? '') ?></span>
            <a href="logout.php">Sign out</a>
        <?php else: ?>
            <a href="login.php">Sign in</a>
            <a href="register.php" class="nav-button">Get started</a>
        <?php endif; ?>
    </nav>
</header>

<main>
-