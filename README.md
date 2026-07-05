# HealthVault Secure API

## SECR4483 Secure Programming - Alternative Assessment 2026

---

## 📌 Project Description

**HealthVault Secure API** is a secure healthcare data management system developed for **SECR4483 Secure Programming** at Universiti Teknologi Malaysia.

This project addresses critical security vulnerabilities found in the legacy HealthVault system:

| Vulnerability | Impact | Solution |
|---------------|--------|----------|
| SQL Injection | Data exfiltration | PDO Prepared Statements |
| XSS | Session hijacking | htmlspecialchars() |
| Weak Encryption (ECB) | Pattern leakage | AES-256-GCM |
| MD5 Password Storage | Hash reversal | Bcrypt (Cost 12) |
| No Rate Limiting | Brute force attacks | 5 attempts/5 minutes |
| Hardcoded Secrets | System compromise | Environment Variables (.env) |

**Security Features Implemented:**
- ✅ PDO prepared statements (SQL Injection prevention)
- ✅ Context-aware output encoding (XSS prevention)
- ✅ AES-256-GCM authenticated encryption
- ✅ Bcrypt password hashing (memory-hard)
- ✅ Rate limiting (5 attempts per 5 minutes)
- ✅ Environment-based secret management (.env)
- ✅ Secure session management (HTTPOnly, Secure, SameSite)
- ✅ Complete security audit logging
- ✅ Multi-byte input validation

## 📂 Code Description

| File | Path | Description |
|------|------|-------------|
| **auth.php** | Root | Staff authentication with Bcrypt verification and rate limiting |
| **search.php** | Root | Patient search with PDO prepared statements and XSS prevention |
| **crypto_vault.php** | Root | AES-256-GCM encryption/decryption with authentication tags |
| **index.php** | Root | Landing page with system overview and test links |
| **web_test.php** | Root | Browser-based test runner for all security features |
| **EncryptionService.php** | classes/ | AES-256-GCM cryptographic operations (encrypt, decrypt, generateKey) |
| **RateLimiter.php** | classes/ | Brute force protection with 5 attempts per 5 minutes |
| **SecurityException.php** | classes/ | Custom exception class for security-related errors |
| **SecurityValidator.php** | classes/ | Input validation with multi-byte character support |
| **secure_config.php** | config/ | Environment variable loader (.env file parser) |
| **database.php** | config/ | PDO database connection with secure settings |
| **medic_vault_db.sql** | database/ | MySQL schema with patient_records and staff_credentials tables |
| **AuthTest.php** | tests/ | PHPUnit tests for Bcrypt verification, rate limiting, input validation |
| **CryptoVaultTest.php** | tests/ | PHPUnit tests for encryption lifecycle, tamper detection, IV uniqueness |
| **IntegrationTest.php** | tests/ | PHPUnit tests for end-to-end pipeline and security headers |
| **run_tests.php** | scripts/ | Automated test runner script for command-line execution |
| **security.log** | logs/ | Audit trail of all authentication and security events |
| **.env** | Root | Environment variables for secrets (database credentials, encryption keys) |
| **.gitignore** | Root | Git exclusions preventing secrets and vendor folder from being committed |
| **phpunit.xml** | Root | PHPUnit configuration for test suites and coverage reporting |
| **composer.json** | Root | PHP dependency management (PHPUnit, PHP_CodeSniffer) |

---

## 👤 Author

| Detail | Information |
|--------|-------------|
| **Name** | Lin Chong Hui |
| **Matric No.** | A22EC0184 |
| **Course** | SECR4483 Secure Programming |
| **Section** | 02 |
| **University** | Universiti Teknologi Malaysia |

---

**✅ All security features implemented and tested.**
