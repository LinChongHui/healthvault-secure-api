<?php
/**
 * auth.php - Secure Staff Authentication System
 * 
 * Security Enhancements:
 * 1. Bcrypt password hashing replaces MD5
 * 2. Multi-byte character validation
 * 3. Secure session management
 * 4. Rate limiting implementation
 * 5. Timing attack prevention
 */

session_start();

// Load environment and configuration
require_once __DIR__ . '/config/secure_config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/RateLimiter.php';

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputKey = $_POST['auth_key'] ?? '';
    $username = trim($_POST['username'] ?? '');
    
    // Validate input bounds
    $byteLength = strlen($inputKey);
    $charLength = mb_strlen($inputKey, 'UTF-8');
    
    if ($byteLength > 512 || $charLength > 256 || empty($inputKey) || empty($username)) {
        logSecurityEvent('AUTH_VALIDATION_FAILURE', $username);
        die('Authentication failed.');
    }
    
    // Check rate limiting
    $rateLimiter = new HealthVault\RateLimiter($username, 5, 300);
    if (!$rateLimiter->allowRequest()) {
        logSecurityEvent('RATE_LIMIT_EXCEEDED', $username);
        die('Too many attempts. Please try again later.');
    }
    
    try {
        // Secure database connection
        $pdo = getSecureDbConnection();
        
        // Retrieve user credentials
        $stmt = $pdo->prepare(
            "SELECT username, auth_key_hash, role 
             FROM staff_credentials 
             WHERE username = :username"
        );
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            // Simulate check to prevent user enumeration
            password_verify($inputKey, '$2y$10$invalidHashDummy');
            logSecurityEvent('AUTH_FAILURE', $username);
            die('Authentication failed.');
        }
        
        // Verify password using Bcrypt
        if (password_verify($inputKey, $user['auth_key_hash'])) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            
            $_SESSION['authenticated'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            
            logSecurityEvent('AUTH_SUCCESS', $username);
            echo 'Access Granted.';
        } else {
            logSecurityEvent('AUTH_FAILURE', $username);
            die('Authentication failed.');
        }
    } catch (PDOException $e) {
        error_log('Authentication error: ' . $e->getMessage());
        die('Authentication service unavailable.');
    }
}

/**
 * Log security events for audit
 */
function logSecurityEvent($event, $username) {
    $logEntry = sprintf(
        "[%s] %s - User: %s - IP: %s\n",
        date('Y-m-d H:i:s'),
        $event,
        $username,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    );
    error_log($logEntry, 3, __DIR__ . '/logs/security.log');
}
?>