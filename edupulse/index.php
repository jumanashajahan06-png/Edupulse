<?php
// index.php — EduPulse Home Page
require_once 'includes/auth.php';
require_once 'includes/db.php';
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPulse — Intelligent Student Productivity Monitor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<!-- ── HERO ── -->
<section class="hero">
    <div class="hero-inner">
        <span class="hero-badge">🎓 Student Intelligence Platform</span>
        <h1>Track, Analyse &amp;<br>Thrive Academically</h1>
        <p>EduPulse monitors your attendance, study habits, and mental wellness in one intelligent dashboard — so you never miss a threshold or burn out in silence.</p>
        <div class="hero-cta">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary">Go to Dashboard →</a>
                <a href="input.php" class="btn btn-outline">Log Today's Data</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary">Get Started Free →</a>
                <a href="about.php" class="btn btn-outline">Learn More</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ── FEATURES ── -->
<section class="section">
    <div class="container">
        <p class="section-label">What We Offer</p>
        <h2 class="section-title">Everything You Need to Stay on Track</h2>
        <p class="section-subtitle">From real-time attendance calculations to burnout predictions, EduPulse is your academic co-pilot.</p>

        <div class="grid-3">
            <div class="card">
                <div class="card-icon amber">📅</div>
                <h3>Smart Attendance</h3>
                <p>Input classes attended vs total. Instantly know your percentage and exactly how many you can skip — or must attend — to hit 75%.</p>
            </div>
            <div class="card">
                <div class="card-icon green">📚</div>
                <h3>Study Tracker</h3>
                <p>Log daily study hours and build a visual history of your academic effort. Identify productive streaks and slow weeks at a glance.</p>
            </div>
            <div class="card">
                <div class="card-icon red">🧠</div>
                <h3>Burnout Detector</h3>
                <p>Our algorithm analyses your study patterns and classifies your stress level as Normal, Moderate, or High — before it's too late.</p>
            </div>
            <div class="card">
                <div class="card-icon navy">📊</div>
                <h3>Live Dashboard</h3>
                <p>A unified view of all your academic data with instant alerts for low attendance, high stress, or missed study sessions.</p>
            </div>
            <div class="card">
                <div class="card-icon amber">🔐</div>
                <h3>Secure Accounts</h3>
                <p>Your data stays yours. Accounts are protected with bcrypt-hashed passwords and PHP session management.</p>
            </div>
            <div class="card">
                <div class="card-icon green">📱</div>
                <h3>Fully Responsive</h3>
                <p>Works seamlessly on mobile, tablet, and desktop. Log your data from anywhere, anytime.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── HOW IT WORKS ── -->
<section class="section" style="background:var(--navy); padding: 80px 5%;">
    <div class="container text-center">
        <p class="section-label" style="color:var(--amber)">Simple Process</p>
        <h2 style="color:var(--white); margin-bottom:.8rem">Up and running in 3 steps</h2>
        <p style="color:rgba(255,255,255,.55); max-width:500px; margin:0 auto 3rem;">No complicated setup. Just create an account and start tracking.</p>

        <div class="grid-3" style="margin-top:0">
            <?php
            $steps = [
                ['01', '📝', 'Create Account', 'Register with your email and course details in under a minute.'],
                ['02', '📋', 'Log Your Data',  'Enter attendance and study hours for each subject/day.'],
                ['03', '🎯', 'Get Insights',   'View your dashboard with burnout status, predictions, and alerts.'],
            ];
            foreach ($steps as $s): ?>
            <div class="card" style="background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.1); color:var(--white);">
                <span style="font-size:2.5rem; font-family:'DM Serif Display',serif; color:var(--amber); opacity:.4"><?= $s[0] ?></span>
                <div style="font-size:2rem; margin:.5rem 0;"><?= $s[1] ?></div>
                <h3 style="color:var(--white); margin-bottom:.5rem"><?= $s[2] ?></h3>
                <p style="color:rgba(255,255,255,.5); font-size:.9rem"><?= $s[3] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:2.5rem">
            <a href="register.php" class="btn btn-primary">Start Tracking Now →</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
