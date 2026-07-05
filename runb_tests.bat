@echo off
title HealthVault Secure API - Test Execution (Question 4)

echo =======================================================
echo   HEALTHVAULT SECURE API - TEST SUITE EXECUTION
echo   SECR4483 Secure Programming - Question 4
echo =======================================================
echo.

echo [1/4] Checking Environment...
cd C:\xampp\htdocs\healthvault-secure-api
if exist .env (
    echo   [+] .env file found
) else (
    echo   [-] .env file missing - copying from example
    copy .env.example .env
)
echo.

echo [2/4] Checking Dependencies...
if exist vendor\bin\phpunit (
    echo   [+] PHPUnit installed
) else (
    echo   [+] Installing PHPUnit...
    composer require --dev phpunit/phpunit ^9.5
)
echo.

echo [3/4] Running PHPUnit Tests...
echo =======================================================
vendor\bin\phpunit --testdox --colors=always
echo =======================================================
echo.

echo [4/4] Generating Test Report...
echo =======================================================
php scripts\run_tests.php
echo =======================================================
echo.

echo =======================================================
echo   ALL TESTS COMPLETED
echo   Please capture screenshots for documentation
echo =======================================================
pause