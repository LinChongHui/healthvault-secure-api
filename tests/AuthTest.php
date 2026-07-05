<?php
use PHPUnit\Framework\TestCase;
use HealthVault\RateLimiter;
use HealthVault\SecurityValidator;
use HealthVault\SecurityException;

class AuthTest extends TestCase
{
    public function testBcryptVerification()
    {
        $password = 'SecurePass123!';
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        $this->assertTrue(password_verify($password, $hash));
        $this->assertFalse(password_verify('wrong', $hash));
    }
    
    public function testRateLimiting()
    {
        $rateLimiter = new RateLimiter('test_user_' . uniqid(), 3, 60);
        
        for ($i = 1; $i <= 3; $i++) {
            $this->assertTrue($rateLimiter->allowRequest(), "Attempt $i should be allowed");
        }
        
        $this->assertFalse($rateLimiter->allowRequest(), '4th attempt should be blocked');
    }
    
    public function testInputValidation()
    {
        // Test valid input
        $result = SecurityValidator::validateAuthInput('valid_input', 512, 256);
        $this->assertEquals('valid_input', $result);
        
        // Test empty input - should throw SecurityException
        $this->expectException(SecurityException::class);
        $this->expectExceptionMessage('Authentication input cannot be empty');
        SecurityValidator::validateAuthInput('', 512, 256);
    }
}