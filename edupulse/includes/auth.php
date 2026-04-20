<?php
// ============================================================
// includes/auth.php — Session helpers & auth guards
// ============================================================

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Redirect to login if user is not authenticated.
 * Call at the top of every protected page.
 */
function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Redirect to dashboard if user IS already logged in.
 * Call on login/register pages to avoid re-login.
 */
function redirectIfLoggedIn(): void {
    if (!empty($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
}

/**
 * Return currently logged-in user's id (or null).
 */
function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Return currently logged-in user's name (or empty string).
 */
function currentUserName(): string {
    return $_SESSION['user_name'] ?? '';
}

/**
 * Destroy session and redirect to login.
 */
function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

/**
 * Sanitise a string for safe HTML output.
 */
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
