<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

requireLogin();

$pageTitle = 'Dashboard';
$bodyClass = 'page-dashboard';
$errors = [];
$success = null;
$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location = trim($_POST['location'] ?? '');
    $severity = trim($_POST['severity'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $allowedSeverity = ['low', 'medium', 'high', 'critical'];

    if ($location === '' || strlen($location) < 3) {
        $errors[] = 'Please enter a valid location.';
    }

    if (!in_array($severity, $allowedSeverity, true)) {
        $errors[] = 'Please select a valid severity level.';
    }

    if ($description === '' || strlen($description) < 10) {
        $errors[] = 'Please provide a description of at least 10 characters.';
    }

    if ($errors === []) {
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->prepare(
                'INSERT INTO flood_reports (user_id, location, severity, description)
                 VALUES (:user_id, :location, :severity, :description)'
            );

            $stmt->execute([
                'user_id' => $userId,
                'location' => $location,
                'severity' => $severity,
                'description' => $description,
            ]);

            $success = 'Flood report submitted successfully.';
        } catch (PDOException $exception) {
            $errors[] = 'Could not save your report. Please try again.';
        }
    }
}

$reports = [];
$stats = [
    'total' => 0,
    'pending' => 0,
    'resolved' => 0,
];

try {
    $pdo = getDbConnection();

    $reportStmt = $pdo->prepare(
        'SELECT location, severity, description, status, reported_at
         FROM flood_reports
         WHERE user_id = :user_id
         ORDER BY reported_at DESC'
    );
    $reportStmt->execute(['user_id' => $userId]);
    $reports = $reportStmt->fetchAll();

    $statsStmt = $pdo->prepare(
        'SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status = "resolved" THEN 1 ELSE 0 END) AS resolved
         FROM flood_reports
         WHERE user_id = :user_id'
    );
    $statsStmt->execute(['user_id' => $userId]);
    $stats = $statsStmt->fetch() ?: $stats;
} catch (PDOException $exception) {
    $errors[] = 'Unable to load dashboard data.';
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="dashboard-section">
    <div class="container">
        <div class="dashboard-header">
            <div>
                <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
                <p class="dashboard-subtitle">
                    District: <strong><?= htmlspecialchars($_SESSION['user_district']) ?></strong>
                    &middot; Email: <?= htmlspecialchars($_SESSION['user_email']) ?>
                </p>
            </div>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success" role="status"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <article class="stat-card">
                <span class="stat-label">Total Reports</span>
                <strong class="stat-value"><?= (int) $stats['total'] ?></strong>
            </article>
            <article class="stat-card">
                <span class="stat-label">Pending</span>
                <strong class="stat-value"><?= (int) $stats['pending'] ?></strong>
            </article>
            <article class="stat-card">
                <span class="stat-label">Resolved</span>
                <strong class="stat-value"><?= (int) $stats['resolved'] ?></strong>
            </article>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h2>Submit a Flood Report</h2>
                <form method="post" action="dashboard.php" class="form">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            placeholder="e.g. Kroo Bay, Freetown"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="severity">Severity</label>
                        <select id="severity" name="severity" required>
                            <option value="">Select severity</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe water level, blocked roads, affected homes..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Report</button>
                </form>
            </div>

            <div class="card">
                <h2>Your Recent Reports</h2>
                <?php if ($reports === []): ?>
                    <p class="empty-state">You have not submitted any flood reports yet.</p>
                <?php else: ?>
                    <div class="report-list">
                        <?php foreach ($reports as $report): ?>
                            <article class="report-item severity-<?= htmlspecialchars($report['severity']) ?>">
                                <div class="report-meta">
                                    <strong><?= htmlspecialchars($report['location']) ?></strong>
                                    <span class="status-pill status-<?= htmlspecialchars($report['status']) ?>">
                                        <?= htmlspecialchars(ucfirst($report['status'])) ?>
                                    </span>
                                </div>
                                <p><?= htmlspecialchars($report['description']) ?></p>
                                <small>
                                    Severity: <?= htmlspecialchars(ucfirst($report['severity'])) ?>
                                    &middot;
                                    <?= htmlspecialchars(date('d M Y, H:i', strtotime($report['reported_at']))) ?>
                                </small>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
