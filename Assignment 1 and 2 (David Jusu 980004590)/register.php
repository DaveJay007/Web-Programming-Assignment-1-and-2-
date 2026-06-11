<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

requireGuest();

$pageTitle = 'Sign Up';
$bodyClass = 'page-auth';
$errors = [];
$old = [
    'full_name' => '',
    'email' => '',
    'district' => '',
];

$districts = [
    'Western Area Urban',
    'Western Area Rural',
    'Bo',
    'Bombali',
    'Bonthe',
    'Kailahun',
    'Kambia',
    'Kenema',
    'Koinadugu',
    'Kono',
    'Moyamba',
    'Port Loko',
    'Pujehun',
    'Tonkolili',
    'Falaba',
    'Karene',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['district'] = trim($_POST['district'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($old['full_name'] === '' || strlen($old['full_name']) < 3) {
        $errors[] = 'Please enter your full name (at least 3 characters).';
    }

    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($old['district'] === '' || !in_array($old['district'], $districts, true)) {
        $errors[] = 'Please select a valid district.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if ($errors === []) {
        try {
            $pdo = getDbConnection();

            $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $check->execute(['email' => $old['email']]);

            if ($check->fetch()) {
                $errors[] = 'An account with this email already exists. Please login instead.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insert = $pdo->prepare(
                    'INSERT INTO users (full_name, email, district, password_hash)
                     VALUES (:full_name, :email, :district, :password_hash)'
                );

                $insert->execute([
                    'full_name' => $old['full_name'],
                    'email' => $old['email'],
                    'district' => $old['district'],
                    'password_hash' => $passwordHash,
                ]);

                $_SESSION['flash_success'] = 'Account created successfully. Please log in.';
                header('Location: login.php');
                exit;
            }
        } catch (PDOException $exception) {
            $errors[] = 'Registration failed. Please check your database connection.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
    <div class="container auth-layout">
        <div class="auth-intro">
            <h1>Create your account</h1>
            <p>Join the community flood reporting network in Sierra Leone.</p>
        </div>

        <div class="card auth-card">
            <?php if ($errors !== []): ?>
                <div class="alert alert-error" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php" class="form" novalidate>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= htmlspecialchars($old['full_name']) ?>"
                        required
                        minlength="3"
                        autocomplete="name"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($old['email']) ?>"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="district">District</label>
                    <select id="district" name="district" required>
                        <option value="">Select your district</option>
                        <?php foreach ($districts as $district): ?>
                            <option value="<?= htmlspecialchars($district) ?>" <?= $old['district'] === $district ? 'selected' : '' ?>>
                                <?= htmlspecialchars($district) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
            </form>

            <p class="form-footer-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
