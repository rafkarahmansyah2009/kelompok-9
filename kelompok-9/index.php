<?php
require_once 'includes/auth.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

// Otherwise, redirect to login page
header("Location: login.php");
exit;
