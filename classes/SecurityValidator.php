<?php
namespace HealthVault;

// Include SecurityException if not already defined
// class SecurityException extends \Exception {}

class SecurityValidator
{
    public static function validateSearchTerm(string $input, int $maxLength = 100): string
    {
        $input = trim($input);
        
        if (strlen($input) > $maxLength) {
            throw new SecurityException('Search term exceeds maximum length.');
        }
        
        if (mb_strlen($input, 'UTF-8') > $maxLength) {
            throw new SecurityException('Search term exceeds maximum character count.');
        }
        
        $input = preg_replace('/[^\p{L}\p{N}\s\-\.]/u', '', $input);
        
        return $input;
    }
    
    public static function validateAuthInput(string $input, int $maxBytes = 512, int $maxChars = 256): string
    {
        // Check empty first
        if (empty($input)) {
            throw new SecurityException('Authentication input cannot be empty.');
        }
        
        if (strlen($input) > $maxBytes) {
            throw new SecurityException('Input exceeds byte length limit.');
        }
        
        if (mb_strlen($input, 'UTF-8') > $maxChars) {
            throw new SecurityException('Input exceeds character length limit.');
        }
        
        return $input;
    }
    
    public static function validatePayload(string $payload, int $maxSize = 10000): string
    {
        if (empty($payload)) {
            throw new SecurityException('Payload cannot be empty.');
        }
        
        if (strlen($payload) > $maxSize) {
            throw new SecurityException('Payload exceeds maximum size.');
        }
        
        return $payload;
    }
}