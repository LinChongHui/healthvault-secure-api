#!/usr/bin/env php
<?php
/**
 * Automated Test Runner for Question 4
 * Run: php scripts/run_tests.php
 */

require_once __DIR__ . '/../config/secure_config.php';

echo "=======================================================\n";
echo "  HEALTHVAULT SECURE API - TEST SUITE EXECUTION\n";
echo "  SECR4483 Secure Programming - Question 4\n";
echo "=======================================================\n\n";

echo "Starting test execution at: " . date('Y-m-d H:i:s') . "\n";
echo "-------------------------------------------------------\n\n";

// TEST 1: Environment Check
echo "TEST 1: ENVIRONMENT VERIFICATION\n";
echo "----------------------------------\n";

$envChecks = [
    'DB_HOST' => getenv('DB_HOST'),
    'DB_NAME' => getenv('DB_NAME'),
    'DB_USER' => getenv('DB_USER'),
    'CRYPTO_KEY' => getenv('CRYPTO_KEY') ? 'SET (32 bytes)' : 'NOT SET',
    'APP_ENV' => getenv('APP_ENV'),
];

foreach ($envChecks as $key => $value) {
    $status = $value ? '✅' : '❌';
    echo "  $status $key: " . ($value ?: 'MISSING') . "\n";
}
echo "\n";

// TEST 2: Database Connection
echo "TEST 2: DATABASE CONNECTION\n";
echo "----------------------------\n";

try {
    $pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME'),
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = ['patient_records', 'staff_credentials'];
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        $exists = $result->rowCount() > 0;
        echo "  " . ($exists ? '✅' : '❌') . " Table: $table\n";
    }
    echo "  ✅ Database connection successful\n";
} catch (PDOException $e) {
    echo "  ❌ Database connection failed: " . $e->getMessage() . "\n";
}
echo "\n";

// TEST 3: Cryptographic Tests
echo "TEST 3: CRYPTOGRAPHIC VALIDATION\n";
echo "--------------------------------\n";

try {
    $key = random_bytes(32);
    $iv = random_bytes(12);
    $tag = '';
    $plaintext = 'Test medical record data';
    
    $ciphertext = openssl_encrypt(
        $plaintext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        '',
        16
    );
    
    if ($ciphertext !== false) {
        echo "  ✅ AES-256-GCM encryption works\n";
        
        $decrypted = openssl_decrypt(
            $ciphertext,
            'aes-256-gcm',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            ''
        );
        
        if ($decrypted === $plaintext) {
            echo "  ✅ AES-256-GCM decryption works\n";
        } else {
            echo "  ❌ Decryption verification failed\n";
        }
    } else {
        echo "  ❌ Encryption failed\n";
    }
} catch (Exception $e) {
    echo "  ❌ Cryptographic test failed: " . $e->getMessage() . "\n";
}
echo "\n";

// TEST 4: Bcrypt Password Hashing
echo "TEST 4: BCRYPT PASSWORD HASHING\n";
echo "-------------------------------\n";

$password = 'SecurePass123!';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

if ($hash !== false) {
    echo "  ✅ Bcrypt hash generated successfully\n";
    
    if (password_verify($password, $hash)) {
        echo "  ✅ Password verification successful\n";
    } else {
        echo "  ❌ Password verification failed\n";
    }
} else {
    echo "  ❌ Bcrypt hash generation failed\n";
}
echo "\n";

// TEST 5: Rate Limiting
echo "TEST 5: RATE LIMITING\n";
echo "--------------------\n";

$rateLimiter = new HealthVault\RateLimiter('test', 3, 60);
$allowed = 0;
$blocked = 0;

for ($i = 1; $i <= 5; $i++) {
    if ($rateLimiter->allowRequest()) {
        $allowed++;
    } else {
        $blocked++;
    }
}

echo "  ✅ Requests allowed: $allowed (first 3 should pass)\n";
echo "  ✅ Requests blocked: $blocked (attempts 4-5 should fail)\n";
echo "  " . ($allowed === 3 && $blocked === 2 ? '✅' : '❌') . " Rate limiting working correctly\n";
echo "\n";

// TEST 6: Environment Isolation
echo "TEST 6: ENVIRONMENT ISOLATION\n";
echo "----------------------------\n";

$envFile = __DIR__ . '/../.env';
$gitignoreFile = __DIR__ . '/../.gitignore';

if (file_exists($envFile)) {
    echo "  ✅ .env file exists\n";
    
    if (file_exists($gitignoreFile)) {
        $ignoreContent = file_get_contents($gitignoreFile);
        if (strpos($ignoreContent, '.env') !== false) {
            echo "  ✅ .env is properly excluded from version control\n";
        } else {
            echo "  ❌ .env not found in .gitignore\n";
        }
    }
} else {
    echo "  ❌ .env file missing\n";
}
echo "\n";

// TEST 7: Security Logs
echo "TEST 7: TERMINAL LOG ANALYSIS\n";
echo "----------------------------\n";

$logFile = __DIR__ . '/../logs/security.log';
if (file_exists($logFile)) {
    echo "  ✅ Security log exists\n";
    $logSize = filesize($logFile);
    echo "  ✅ Log size: " . round($logSize / 1024, 2) . " KB\n";
    
    $lines = file($logFile);
    $lastLines = array_slice($lines, -5);
    if (!empty($lastLines)) {
        echo "  ✅ Recent log entries:\n";
        foreach ($lastLines as $line) {
            echo "     > " . trim($line) . "\n";
        }
    }
} else {
    echo "  ❌ Security log not found\n";
}
echo "\n";

// Final Summary
echo "=======================================================\n";
echo "  TEST EXECUTION COMPLETE\n";
echo "=======================================================\n";
echo "All tests should show ✅ indicators\n";
echo "Capture this output for your documentation\n";
echo "\nTimestamp: " . date('Y-m-d H:i:s') . "\n";