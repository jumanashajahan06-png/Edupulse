<?php
// register.php — User Registration
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Redirect if already logged in
redirectIfLoggedIn();

$error   = '';
$success = '';

// ── Handle POST ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email']     ?? '');
    $password = $_POST['password']        ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $course   = trim($_POST['course']    ?? '');
    $year     = intval($_POST['year']    ?? 0);

    // ── Server-side validation ──
    if (strlen($fullName) < 3) {
        $error = 'Full name must be at least 3 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $db = getDB();

        // Check for duplicate email
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            // Hash password with bcrypt
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $insert = $db->prepare(
                'INSERT INTO users (full_name, email, password, course, year)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $insert->execute([$fullName, $email, $hashed, $course, $year ?: null]);

            // Auto-login after registration
            $_SESSION['user_id']   = $db->lastInsertId();
            $_SESSION['user_name'] = $fullName;

            header('Location: dashboard.php');
            exit;
        }
    }
}

$currentPage = 'register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — EduPulse</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<section class="section" style="min-height:calc(100vh - 70px); display:flex; align-items:center; justify-content:center; padding: 60px 5%;">
    <div class="form-wrap" style="max-width:560px">

        <div style="text-align:center; margin-bottom:2rem">
            <div style="font-size:2.5rem">📊</div>
            <h2 style="color:var(--navy); margin:.5rem 0 .3rem">Create Your Account</h2>
            <p style="font-size:.9rem">Start tracking your academic progress today</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger php-alert">⚠ <?= e($error) ?></div>
        <?php endif; ?>

        <form id="registerForm" method="POST" action="register.php" novalidate>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= e($_POST['full_name'] ?? '') ?>"
                       placeholder="e.g. Arjun Sharma" required>
                <span class="form-error"></span>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= e($_POST['email'] ?? '') ?>"
                       placeholder="you@college.edu" required>
                <span class="form-error"></span>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="course">Course / Branch</label>
                    <input type="text" id="course" name="course"
                           value="<?= e($_POST['course'] ?? '') ?>"
                           placeholder="e.g. Computer Science">
                </div>
                <div class="form-group">
                    <label for="year">Academic Year</label>
                    <select id="year" name="year">
                        <option value="">Select year</option>
                        <?php for ($y = 1; $y <= 4; $y++): ?>
                            <option value="<?= $y ?>" <?= (($_POST['year'] ?? '') == $y) ? 'selected' : '' ?>>
                                Year <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password <span style="color:var(--muted); font-weight:400">(min. 8 chars)</span></label>
                <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                <span class="form-error"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required>
                <span class="form-error"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:.5rem">
                Create Account →
            </button>

        </form>

        <hr class="divider">
        <p class="text-center" style="font-size:.9rem">
            Already have an account? <a href="login.php" style="color:var(--navy); font-weight:600">Sign in here</a>
        </p>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
