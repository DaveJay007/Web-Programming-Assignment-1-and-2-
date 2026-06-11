<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/session.php';

$pageTitle = $pageTitle ?? APP_NAME;
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="<?= htmlspecialchars(APP_NAME) ?> home">
                <img src="assets/images/logo.svg" alt="<?= htmlspecialchars(APP_NAME) ?> logo" class="logo">
                <div class="brand-text">
                    <span class="brand-name"><?= htmlspecialchars(APP_NAME) ?></span>
                    <span class="brand-tagline">SDG 11 · Sustainable Communities</span>
                </div>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="index.php">Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline btn-small">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary btn-small">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="site-main">
