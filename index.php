<?php
/**
 * index.php - HealthVault Secure API Landing Page
 * SECR4483 Secure Programming - Alternative Assessment 2026
 */

// Load environment and configuration
require_once __DIR__ . '/config/secure_config.php';

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthVault Secure API</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 40px auto; padding: 20px; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 20px; border-radius: 0 0 8px 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .test-link { display: block; padding: 15px; margin: 10px 0; background: #ecf0f1; border-radius: 4px; text-decoration: none; color: #2c3e50; border-left: 4px solid #3498db; }
        .test-link:hover { background: #d5dbdb; }
        .status-pass { background: #27ae60; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; float: right; }
        .endpoint { font-family: monospace; background: #ecf0f1; padding: 2px 6px; border-radius: 3px; }
        .status { background: #27ae60; color: white; padding: 10px; border-radius: 4px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 HealthVault Secure API</h1>
        <p>SECR4483 - Alternative Assessment 2026</p>
    </div>
    <div class="content">
        <div class="status">
            ✅ System Status: Operational & Secure
        </div>
        
        <h2>📋 Available Endpoints</h2>
        <ul>
            <li><strong>Search Records</strong> - <span class="endpoint">POST /search.php</span></li>
            <li><strong>Authentication</strong> - <span class="endpoint">POST /auth.php</span></li>
            <li><strong>Cryptographic Vault</strong> - <span class="endpoint">POST /crypto_vault.php</span></li>
        </ul>
        
        <h2>🧪 Test Suite</h2>
        <a href="web_test.php" class="test-link">
            <strong>🔬 Run Full Test Suite</strong>
            <span class="status-pass">RUN</span>
            <br>
            <small>All tests: Environment, Database, Crypto, Bcrypt, Rate Limiting, Logs</small>
        </a>
        
        <h2>🔐 Security Features</h2>
        <ul>
            <li>✅ PDO Prepared Statements (SQL Injection Protection)</li>
            <li>✅ htmlspecialchars Output Encoding (XSS Protection)</li>
            <li>✅ AES-256-GCM Authenticated Encryption</li>
            <li>✅ Bcrypt Password Hashing (Memory-Hard)</li>
            <li>✅ Rate Limiting for Authentication</li>
            <li>✅ Secure Session Management</li>
            <li>✅ Environment-Based Secrets</li>
            <li>✅ Automated PHPUnit Testing</li>
        </ul>
        
        <hr>
        <small>
            SECR4483 Secure Programming - Alternative Assessment 2026
            <br>
            <a href="https://github.com/yourusername/healthvault-secure-api" target="_blank">
                View Repository
            </a>
        </small>
    </div>
</body>
</html>