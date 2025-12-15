<?php
// auth.php - Authentication Helper for Admin Panel
session_start();

/**
 * Get admin credentials from environment or defaults
 */
function get_admin_credentials() {
    // Try environment variables first
    $user = getenv('ADMIN_USER') ?: null;
    $pass = getenv('ADMIN_PASS') ?: null;
    
    // Fallback to database.ini
    if (!$user || !$pass) {
        $iniPath = __DIR__ . '/database.ini';
        if (file_exists($iniPath)) {
            $config = parse_ini_file($iniPath, true);
            if (isset($config['admin'])) {
                $user = $config['admin']['username'] ?? null;
                $pass = $config['admin']['password'] ?? null;
            }
        }
    }
    
    // Default credentials (change in production!)
    return [
        'username' => $user ?: 'admin',
        'password' => $pass ?: 'hospital@2024'
    ];
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require authentication - redirect to login if not authenticated
 */
function require_auth() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Attempt to log in with credentials
 * @return bool True if login successful
 */
function attempt_login($username, $password) {
    $creds = get_admin_credentials();
    
    if ($username === $creds['username'] && $password === $creds['password']) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['login_time'] = time();
        return true;
    }
    return false;
}

/**
 * Log out the current user
 */
function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Get logged in username
 */
function get_admin_user() {
    return $_SESSION['admin_user'] ?? 'Admin';
}
?>
