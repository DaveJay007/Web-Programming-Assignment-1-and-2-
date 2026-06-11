<?php

declare(strict_types=1);

$pageTitle = 'Home';
$bodyClass = 'page-home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="badge">Digital Public Good · Sierra Leone</span>
            <h1>Report floods. Protect your community.</h1>
            <p>
                During rainy season, flooding affects thousands of families across Freetown,
                Bo, Kenema, and rural districts. This system lets residents report flood
                incidents quickly so communities and responders can act sooner.
            </p>
            <div class="hero-actions">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Create Account</a>
                    <a href="login.php" class="btn btn-outline">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-card">
            <h2>Why this matters</h2>
            <ul class="feature-list">
                <li>Supports <strong>SDG 11</strong> — sustainable cities and communities</li>
                <li>Helps track flood-prone areas during heavy rainfall</li>
                <li>Gives citizens a simple way to share location and severity</li>
                <li>Builds a local record of incidents for planning and response</li>
            </ul>
        </div>
    </div>
</section>

<section class="info-section">
    <div class="container info-grid">
        <article class="info-card">
            <h3>1. Register</h3>
            <p>Create a secure account with your name, email, and district.</p>
        </article>
        <article class="info-card">
            <h3>2. Report</h3>
            <p>Log in and submit flood reports from your dashboard.</p>
        </article>
        <article class="info-card">
            <h3>3. Respond</h3>
            <p>View your submitted reports and track their status.</p>
        </article>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
