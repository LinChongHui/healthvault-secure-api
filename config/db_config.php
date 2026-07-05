<?php
// db_config.php - Secure Relational Database Subsystem Initialization
declare(strict_types=1);

// Decouple configurations into separate variable arrays or system parameters
$host    = getenv('DB_HOST') ?: '127.0.0.1';
$db      = getenv('DB_NAME') ?: 'medic_vault_db';
$charset = 'utf8mb4';

// DEFENSE: Establish isolated lease access privileges instead of system high-privilege root accounts
$user    = getenv('DB_USER') ?: 'medichain_app_user'; 
$pass    = getenv('DB_PASSWORD') ?: 'HighlySecureApplicationPassword2026!';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    // Force true exception throwing modes to support clean automated error recovery architectures
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // CRITICAL: Disable emulated prepared statements to ensure queries are pre-compiled on the RDBMS
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     error_log("Critical Database Connection Loss Framework Interruption: " . $e->getMessage());
     die("Infrastructure connectivity interruption. Processing halted.");
}
?>