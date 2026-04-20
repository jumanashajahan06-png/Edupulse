<?php
// includes/nav.php — Shared navigation bar
// Requires $currentPage variable to be set before including
if (session_status() === PHP_SESSION_NONE) session_start();
$loggedIn = !empty($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$page = $currentPage ?? '';
?>
<nav class="navbar">
    <a href="index.php" class="nav-brand">
        📊 Edu<span>Pulse</span>
    </a>
    <button class="nav-toggle" aria-label="Toggle menu">
        <span></span><span></span><span></span>
    </button>
    <ul class="nav-links">
        <li><a href="index.php"   class="<?= $page==='home'    ? 'active' : '' ?>">Home</a></li>
        <li><a href="about.php"   class="<?= $page==='about'   ? 'active' : '' ?>">About</a></li>
        <?php if ($loggedIn): ?>
            <li><a href="dashboard.php" class="<?= $page==='dashboard' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="input.php"     class="<?= $page==='input'     ? 'active' : '' ?>">Log Data</a></li>
            <li><a href="contact.php"   class="<?= $page==='contact'   ? 'active' : '' ?>">Contact</a></li>
            <li><a href="logout.php" class="btn nav-btn">👋 <?= e($userName) ?></a></li>
        <?php else: ?>
            <li><a href="contact.php" class="<?= $page==='contact' ? 'active' : '' ?>">Contact</a></li>
            <li><a href="login.php"   class="<?= $page==='login'   ? 'active' : '' ?>">Login</a></li>
            <li><a href="register.php" class="btn nav-btn">Get Started</a></li>
        <?php endif; ?>
    </ul>
</nav>
