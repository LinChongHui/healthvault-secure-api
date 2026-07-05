<?php
/**
 * search.php - Secure Patient Record Search Proxy
 * 
 * Security Enhancements:
 * 1. PDO prepared statements prevent SQL injection
 * 2. htmlspecialchars prevents XSS attacks
 * 3. Input validation with maximum length checks
 * 4. Error handling without information leakage
 */

// Load environment configuration
require_once __DIR__ . '/config/secure_config.php';
require_once __DIR__ . '/config/database.php';

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Content-Type: text/html; charset=utf-8');

// Get and validate search keyword
$keyword = trim($_GET['keyword'] ?? '');
if (strlen($keyword) > 100) {
    die('Search term exceeds maximum length.');
}

try {
    // Get secure database connection
    $pdo = getSecureDbConnection();
    
    // Parameterized query prevents SQL injection
    $stmt = $pdo->prepare(
        "SELECT id, name, illness_history 
         FROM patient_records 
         WHERE name LIKE :keyword 
         LIMIT 50"
    );
    
    $searchPattern = '%' . $keyword . '%';
    $stmt->execute([':keyword' => $searchPattern]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Display results with XSS prevention
    if (count($results) > 0) {
        $encodedKeyword = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
        echo '<div class="search-results">';
        echo '<p><strong>Search results for:</strong> ' . $encodedKeyword . '</p>';
        
        foreach ($results as $row) {
            $encodedName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
            $encodedHistory = htmlspecialchars($row['illness_history'], ENT_QUOTES, 'UTF-8');
            
            echo '<div class="record">';
            echo '<p><strong>Patient:</strong> ' . $encodedName . '</p>';
            echo '<p><strong>History:</strong> ' . $encodedHistory . '</p>';
            echo '</div><hr>';
        }
        echo '</div>';
    } else {
        echo '<p>No records found for: ' . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . '</p>';
    }
} catch (PDOException $e) {
    // Log error without exposing details
    error_log('Search error: ' . $e->getMessage());
    echo '<p>Search service temporarily unavailable.</p>';
} catch (Exception $e) {
    error_log('Unexpected search error: ' . $e->getMessage());
    echo '<p>An unexpected error occurred.</p>';
}
?>