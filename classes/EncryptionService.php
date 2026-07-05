<?php
namespace HealthVault;

// Define SecurityException FIRST
//class SecurityException extends \Exception {}

class EncryptionService
{
    private $key;
    private $algorithm = 'aes-256-gcm';
    private $tagLength = 16;
    private $ivLength = 12;
    
    public function __construct(string $key, string $algorithm = 'aes-256-gcm')
    {
        if (strlen($key) !== 32) {
            throw new SecurityException('Invalid encryption key length. Must be 32 bytes.');
        }
        
        if (!in_array($algorithm, openssl_get_cipher_methods())) {
            throw new SecurityException('Unsupported encryption algorithm.');
        }
        
        $this->key = $key;
        $this->algorithm = $algorithm;
    }
    
    public function encrypt(string $plaintext): array
    {
        $iv = random_bytes($this->ivLength);
        $tag = '';
        
        $ciphertext = openssl_encrypt(
            $plaintext,
            $this->algorithm,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            $this->tagLength
        );
        
        if ($ciphertext === false) {
            throw new SecurityException('Encryption operation failed.');
        }
        
        return [
            'ciphertext' => $ciphertext,
            'iv' => $iv,
            'tag' => $tag
        ];
    }
    
    public function decrypt(string $ciphertext, string $iv, string $tag): string
    {
        if (strlen($iv) !== $this->ivLength) {
            throw new SecurityException('Invalid IV length. Expected 12 bytes.');
        }
        
        if (strlen($tag) !== $this->tagLength) {
            throw new SecurityException('Invalid tag length. Expected 16 bytes.');
        }
        
        if (empty($ciphertext)) {
            throw new SecurityException('Ciphertext cannot be empty.');
        }
        
        $plaintext = openssl_decrypt(
            $ciphertext,
            $this->algorithm,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            ''
        );
        
        if ($plaintext === false) {
            throw new SecurityException('Decryption authentication failure. Data may have been tampered.');
        }
        
        return $plaintext;
    }
    
    public static function generateKey(): string
    {
        return random_bytes(32);
    }
}