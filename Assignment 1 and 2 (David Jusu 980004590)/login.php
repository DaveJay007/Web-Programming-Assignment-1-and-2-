<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

requireGuest();

$pageTitle = 'Login';
$bodyClass = 'page-auth';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if ($errors === []) {
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->prepare(
                'SELECT id, full_name, email, district, password_hash
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid email or password.';
            } else {
                loginUser(
                    (int) $user['id'],
                    $user['full_name'],
                    $user['email'],
                    $user['district']
                );

                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $exception) {
            $errors[] = 'Login failed. Please check your database connection.';
        }
    }
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

if (isset($_GET['logged_out'])) {
    $flashSuccess = 'You have been logged out successfully.';
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
    <div class="container auth-layout">
        <div class="auth-intro">
            <h1>Welcome back</h1>
            <p>Log in to view your dashboard and submit flood reports.</p>
        </div>

        <div class="card auth-card">
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success" role="status">
                    <?= htmlspecialchars($flashSuccess) ?>
                </div>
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

            <form method="post" action="login.php" class="form" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <p class="form-footer-text">
                New here?
                <a href="register.php">Create an account</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
