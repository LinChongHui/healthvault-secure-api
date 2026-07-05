<?php
/**
 * crypto_vault.php - Secure Encryption Service with AES-256-GCM
 * 
 * Security Enhancements:
 * 1. AES-256-GCM authenticated encryption
 * 2. Secure random IV generation
 * 3. Authentication tag verification
 * 4. Proper error handling
 * 5. Environment-based key storage
 */

require_once __DIR__ . '/config/secure_config.php';
require_once __DIR__ . '/classes/EncryptionService.php';

// Load configuration
$cryptoKey = base64_decode(getenv('CRYPTO_KEY'));
$algorithm = getenv('ENCRYPTION_ALGORITHM') ?: 'aes-256-gcm';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $payload = $_POST['payload'] ?? '';
    $encryptedData = $_POST['encrypted_data'] ?? '';
    $iv = $_POST['iv'] ?? '';
    $tag = $_POST['tag'] ?? '';
    
    try {
        $crypto = new HealthVault\EncryptionService($cryptoKey);
        
        if ($action === 'encrypt') {
            // Validate input
            if (empty($payload) || strlen($payload) > 10000) {
                throw new HealthVault\SecurityException('Invalid payload size.');
            }
            
            $result = $crypto->encrypt($payload);
            
            echo json_encode([
                'status' => 'success',
                'data' => base64_encode($result['ciphertext']),
                'iv' => base64_encode($result['iv']),
                'tag' => base64_encode($result['tag'])
            ]);
            
        } elseif ($action === 'decrypt') {
            // Validate required parameters
            if (empty($encryptedData) || empty($iv) || empty($tag)) {
                throw new HealthVault\SecurityException('Missing decryption parameters.');
            }
            
            $plaintext = $crypto->decrypt(
                base64_decode($encryptedData),
                base64_decode($iv),
                base64_decode($tag)
            );
            
            echo json_encode([
                'status' => 'success',
                'data' => $plaintext
            ]);
            
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        }
        
    } catch (HealthVault\SecurityException $e) {
        // Log error without exposing sensitive details
        error_log('Encryption error: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Secure vault operation failed.'
        ]);
    } catch (Exception $e) {
        error_log('Unexpected encryption error: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'An unexpected error occurred.'
        ]);
    }
}
?>