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
