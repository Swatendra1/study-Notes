<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $branch = sanitize_branch($_POST['branch'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        set_flash('error', 'Please fill in all required fields.');
        redirect('signup.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid email address.');
        redirect('signup.php');
    }

    if ($email === strtolower(ADMIN_EMAIL)) {
        set_flash('error', 'This email is reserved for the admin account.');
        redirect('signup.php');
    }

    if (strlen($password) < 6) {
        set_flash('error', 'Password must be at least 6 characters long.');
        redirect('signup.php');
    }

    try {
        $checkStmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $checkStmt->bind_param('s', $email);
        $checkStmt->execute();

        if ($checkStmt->get_result()->fetch_assoc()) {
            set_flash('error', 'This email is already registered.');
            redirect('signup.php');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $role = 'student';

        $insertStmt = db()->prepare('INSERT INTO users (name, email, password, branch, role) VALUES (?, ?, ?, ?, ?)');
        $insertStmt->bind_param('sssss', $name, $email, $hashedPassword, $branch, $role);
        $insertStmt->execute();

        set_flash('success', 'Signup successful. Please login to continue.');
        redirect('login.php');
    } catch (Throwable $e) {
        set_flash('error', 'Unable to create account. Please verify the database setup.');
        redirect('signup.php');
    }
}

$pageTitle = 'Sign Up';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-section">
    <div class="container form-wrap">
        <div class="form-card">
            <span class="eyebrow">Sign Up</span>
            <h1>Create your student account</h1>
            <p>Join the platform to upload branch-wise PDF notes and help classmates learn faster.</p>
            <form action="signup.php" method="post" class="site-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    <span>Full Name</span>
                    <input type="text" name="name" placeholder="Your full name" required>
                </label>
                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" placeholder="student@example.com" required>
                </label>
                <label>
                    <span>Branch</span>
                    <select name="branch" required>
                        <?php foreach (BRANCHES as $branch): ?>
                            <option value="<?= e($branch) ?>"><?= e($branch) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Minimum 6 characters" minlength="6" required>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Create Account</button>
            </form>
            <p class="form-footer">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
