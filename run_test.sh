#!/bin/bash
# HealthVault Secure API - Test Execution (Question 4)

echo "======================================================"
echo "  HEALTHVAULT SECURE API - TEST SUITE EXECUTION"
echo "  SECR4483 Secure Programming - Question 4"
echo "======================================================"
echo ""

# Navigate to project
cd /var/www/html/healthvault-secure-api

# Check .env
echo "[1/4] Checking Environment..."
if [ -f .env ]; then
    echo "  [+] .env file found"
else
    echo "  [-] .env file missing - copying from example"
    cp .env.example .env
fi
echo ""

# Check dependencies
echo "[2/4] Checking Dependencies..."
if [ -d vendor/bin ]; then
    echo "  [+] Dependencies installed"
else
    echo "  [+] Installing dependencies..."
    composer install
fi
echo ""

# Run tests
echo "[3/4] Running PHPUnit Tests..."
echo "======================================================"
./vendor/bin/phpunit --testdox --colors=always
echo "======================================================"
echo ""

# Generate report
echo "[4/4] Generating Test Report..."
echo "======================================================"
php scripts/run_tests.php
echo "======================================================"
echo ""

echo "======================================================"
echo "  ALL TESTS COMPLETED"
echo "  Please capture screenshots for documentation"
echo "======================================================"