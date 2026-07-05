<?php
/**
 * Web-Based Test Runner
 * Runs all tests directly in browser
 * Access: http://localhost/healthvault-secure-api/run_tests_web.php
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>PHPUnit Test Runner - Browser</title>
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 20px auto; padding: 20px; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 20px; border-radius: 8px; }
        .test-group { background: white; padding: 15px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .test-pass { color: #27ae60; }
        .test-fail { color: #e74c3c; }
        .pass { color: #27ae60; font-weight: bold; }
        .fail { color: #e74c3c; font-weight: bold; }
        pre { background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 4px; overflow: auto; font-size: 12px; }
        .summary { background: #27ae60; color: white; padding: 15px; border-radius: 8px; text-align: center; font-size: 20px; }
        .summary-fail { background: #e74c3c; color: white; padding: 15px; border-radius: 8px; text-align: center; font-size: 20px; }
    </style>
</head>
<body>
    <div class='header'>
        <h1>🧪 PHPUnit Test Runner (Browser Version)</h1>
        <p>Running tests from: tests/*Test.php</p>
    </div>";

// Include required classes
require_once __DIR__ . '/classes/EncryptionService.php';
require_once __DIR__ . '/classes/RateLimiter.php';
require_once __DIR__ . '/classes/SecurityValidator.php';

// Count results
$totalTests = 0;
$passedTests = 0;
$failedTests = 0;
$testResults = [];

// ============================================
// LOAD AND RUN TESTS
// ============================================

// Include all test files
$testFiles = glob(__DIR__ . '/tests/*Test.php');

foreach ($testFiles as $file) {
    $className = pathinfo($file, PATHINFO_FILENAME);
    echo "<div class='test-group'>";
    echo "<h2>📁 Test Suite: $className</h2>";
    
    try {
        require_once $file;
        
        // Check if class exists
        if (class_exists($className)) {
            $reflection = new ReflectionClass($className);
            $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
            
            $testInstance = new $className();
            if (method_exists($testInstance, 'setUp')) {
                $testInstance->setUp();
            }
            
            $classPassed = true;
            
            foreach ($methods as $method) {
                $methodName = $method->getName();
                if (strpos($methodName, 'test') === 0) {
                    $totalTests++;
                    echo "<div style='padding: 5px 0;'>";
                    echo "  <span style='display: inline-block; width: 30px;'>";
                    
                    try {
                        $testInstance->$methodName();
                        echo "<span class='pass'>✅</span>";
                        $passedTests++;
                    } catch (Exception $e) {
                        echo "<span class='fail'>❌</span>";
                        $failedTests++;
                        $classPassed = false;
                        echo "  </span>";
                        echo " <strong>$methodName</strong>";
                        echo " <span style='color: #e74c3c; font-size: 12px;'>" . htmlspecialchars($e->getMessage()) . "</span>";
                        echo "</div>";
                        continue;
                    }
                    
                    echo "  </span>";
                    echo " <strong>$methodName</strong>";
                    echo "</div>";
                }
            }
            
            if ($classPassed) {
                echo "<div style='margin-top: 10px;'><span class='pass'>✅ All tests passed in $className</span></div>";
            } else {
                echo "<div style='margin-top: 10px;'><span class='fail'>❌ Some tests failed in $className</span></div>";
            }
        } else {
            echo "<div class='fail'>❌ Class $className not found after including file</div>";
        }
    } catch (Exception $e) {
        echo "<div class='fail'>❌ Error loading tests: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "</div>";
}

// ============================================
// SUMMARY
// ============================================
echo "<div class='test-group'>";
echo "<h2>📊 Test Summary</h2>";
echo "<table style='width: 100%; border-collapse: collapse;'>";
echo "<tr style='background: #ecf0f1;'>";
echo "  <th style='padding: 10px; text-align: left;'>Metric</th>";
echo "  <th style='padding: 10px; text-align: right;'>Count</th>";
echo "</tr>";
echo "<tr>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd;'>Total Tests</td>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd; text-align: right;'>$totalTests</td>";
echo "</tr>";
echo "<tr>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd; color: #27ae60;'>✅ Passed</td>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd; text-align: right; color: #27ae60;'>$passedTests</td>";
echo "</tr>";
echo "<tr>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd; color: #e74c3c;'>❌ Failed</td>";
echo "  <td style='padding: 10px; border-bottom: 1px solid #ddd; text-align: right; color: #e74c3c;'>$failedTests</td>";
echo "</tr>";
echo "</table>";

if ($failedTests == 0) {
    echo "<div class='summary' style='margin-top: 15px;'>✅ ALL $totalTests TESTS PASSED!</div>";
} else {
    echo "<div class='summary-fail' style='margin-top: 15px;'>❌ $failedTests TESTS FAILED!</div>";
}

echo "</div>";

echo "<hr>";
echo "<small>SECR4483 Secure Programming - Alternative Assessment 2026</small>";
echo "</body></html>";