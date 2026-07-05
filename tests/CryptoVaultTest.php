<?php
use PHPUnit\Framework\TestCase;
use HealthVault\EncryptionService;
use HealthVault\SecurityException;

class CryptoVaultTest extends TestCase
{
    private $encryptionService;
    private $testKey;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->testKey = random_bytes(32);
        $this->encryptionService = new EncryptionService($this->testKey);
    }
    
    // ... other tests ...
    
    /**
     * TEST: Empty input rejection
     * Expected: GREEN PASS
     */
    public function testEmptyInputRejection()
    {
        // Test 1: Empty ciphertext with valid IV and tag
        // This will check ciphertext first, then empty check
        $validIv = str_repeat('a', 12);
        $validTag = str_repeat('b', 16);
        
        $this->expectException(SecurityException::class);
        // The actual exception message is "Ciphertext cannot be empty" 
        // because we pass valid IV and tag, so it reaches the empty ciphertext check
        $this->expectExceptionMessage('Ciphertext cannot be empty');
        
        // Decrypt with empty ciphertext but valid IV and tag
        $this->encryptionService->decrypt('', $validIv, $validTag);
    }
}