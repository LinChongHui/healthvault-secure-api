<?php
namespace HealthVault;

class RateLimiter
{
    private $identifier;
    private $maxAttempts;
    private $windowSeconds;
    private $storage = [];
    private $storageFile;
    
    public function __construct(string $identifier, int $maxAttempts = 5, int $windowSeconds = 300)
    {
        $this->identifier = $identifier;
        $this->maxAttempts = $maxAttempts;
        $this->windowSeconds = $windowSeconds;
        $this->storageFile = __DIR__ . '/../logs/rate_limit_' . md5($identifier) . '.json';
        
        // Create logs directory if not exists
        $logDir = dirname($this->storageFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $this->loadAttempts();
    }
    
    public function allowRequest(): bool
    {
        $this->cleanExpiredAttempts();
        
        $attempts = count($this->storage);
        
        if ($attempts >= $this->maxAttempts) {
            return false;
        }
        
        $this->storage[] = time();
        $this->saveAttempts();
        return true;
    }
    
    private function cleanExpiredAttempts(): void
    {
        $cutoff = time() - $this->windowSeconds;
        $this->storage = array_filter($this->storage, function($timestamp) use ($cutoff) {
            return $timestamp > $cutoff;
        });
        $this->saveAttempts();
    }
    
    private function loadAttempts(): void
    {
        if (file_exists($this->storageFile)) {
            $data = file_get_contents($this->storageFile);
            $this->storage = json_decode($data, true) ?: [];
        }
    }
    
    private function saveAttempts(): void
    {
        file_put_contents($this->storageFile, json_encode(array_values($this->storage)));
    }
}