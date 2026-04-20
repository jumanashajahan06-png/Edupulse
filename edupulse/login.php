<?php
// login.php — User Login
require_once 'includes/auth.php';
require_once 'includes/db.php';

redirectIfLoggedIn();

$error = '';

// ── Handle POST ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare('SELECT id, full_name, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verify hashed password
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

$currentPage = 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<section class="section" style="min-height:calc(100vh - 70px); display:flex; align-items:center; justify-content:center; padding: 60px 5%;">
    <div class="form-wrap">

        <div style="text-align:center; margin-bottom:2rem">
            <div style="font-size:2.5rem">🔐</div>
            <h2 style="color:var(--navy); margin:.5rem 0 .3rem">Welcome Back</h2>
            <p style="font-size:.9rem">Sign in to view your academic dashboard</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger php-alert">⚠ <?= e($error) ?></div>
        <?php endif; ?>

        <!-- Demo credentials hint -->
        <div class="alert alert-info" style="font-size:.85rem">
            💡 <strong>Demo:</strong> demo@edupulse.com &nbsp;/&nbsp; password
        </div>

        <form id="loginForm" method="POST" action="login.php" novalidate>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= e($_POST['email'] ?? '') ?>"
                       placeholder="you@college.edu" required>
                <span class="form-error"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required>
                <span class="form-error"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:.5rem">
                Sign In →
            </button>

        </form>

        <hr class="divider">
        <p class="text-center" style="font-size:.9rem">
            Don't have an account? <a href="register.php" style="color:var(--navy); font-weight:600">Register here</a>
        </p>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
