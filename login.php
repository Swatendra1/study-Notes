<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'admin/dashboard.php' : 'index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        set_flash('error', 'Please enter email and password.');
        redirect('login.php');
    }

    if ($email === strtolower(ADMIN_EMAIL) && $password === ADMIN_PASSWORD) {
        login_user([
            'id' => 0,
            'name' => 'Administrator',
            'email' => ADMIN_EMAIL,
            'branch' => 'Admin',
            'role' => 'admin',
        ]);
        set_flash('success', 'Admin login successful.');
        redirect('admin/dashboard.php');
    }

    try {
        $stmt = db()->prepare('SELECT id, name, email, password, branch, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user || !password_verify($password, $user['password'])) {
            set_flash('error', 'Invalid email or password.');
            redirect('login.php');
        }

        login_user($user);
        set_flash('success', 'Welcome back, ' . $user['name'] . '.');
        redirect(($user['role'] ?? 'student') === 'admin' ? 'admin/dashboard.php' : 'index.php');
    } catch (Throwable $e) {
        set_flash('error', 'Unable to login. Please check your database configuration.');
        redirect('login.php');
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-section">
    <div class="container form-wrap">
        <div class="form-card">
            <span class="eyebrow">Login</span>
            <h1>Access your StudyShare account</h1>
            <p>Login to upload notes, rate PDFs, and manage your downloads.</p>
            <form action="login.php" method="post" class="site-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" placeholder="student@example.com" required>
                </label>
                <label>
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Enter password" required>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Login</button>
            </form>
            <p class="form-footer">New here? <a href="signup.php">Create an account</a></p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
