<?php
/**
 * Authentication functions for Tugende! application
 */

/**
 * Check if a user is logged in
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login page if user is not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . 'login.php');
        exit();
    }
}

/**
 * Redirect to home page if user is already logged in
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: ' . SITE_URL . 'index.php');
        exit();
    }
}

/**
 * Get the current user's ID
 * @return int|null User ID if logged in, null otherwise
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Log in a user
 * @param int $userId User ID to log in
 * @param string $username Username for the session
 * @param string $role User role (optional)
 */
function loginUser($userId, $username, $role = 'user') {
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Clear any redirect URL
    $redirectUrl = $_SESSION['redirect_url'] ?? SITE_URL . 'index.php';
    unset($_SESSION['redirect_url']);
    
    header('Location: ' . $redirectUrl);
    exit();
}

/**
 * Log out the current user
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = [];
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header('Location: ' . SITE_URL . 'login.php');
    exit();
}

/**
 * Check if current user has admin privileges
 * @return bool True if user is an admin, false otherwise
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require admin privileges
 */
function requireAdmin() {
    if (!isAdmin()) {
        $_SESSION['error'] = 'You do not have permission to access this page.';
        header('Location: ' . SITE_URL . 'index.php');
        exit();
    }
}
