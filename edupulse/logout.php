<?php
// logout.php — Destroy session and redirect
require_once 'includes/auth.php';
logout(); // defined in auth.php — clears session and redirects to login
