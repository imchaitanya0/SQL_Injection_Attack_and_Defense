# SECURITY.md — SQL Injection: Attack Analysis and Defense

## 1. How SQL Injection Works

SQL Injection (SQLi) is a code injection attack where an attacker inserts malicious SQL statements into input fields that are directly concatenated into database queries. When user input is not sanitized or parameterized, the database engine cannot distinguish between the developer's intended SQL code and the attacker's injected payload. This allows the attacker to read, modify, or delete data, bypass authentication, and potentially take full control of the database server.

**Vulnerable Query Pattern:**
```php
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
```
In this query, `$username` and `$password` are directly interpolated from user input. An attacker can craft input that closes the string literal and appends arbitrary SQL logic.

---

## 2. Types of Attacks Performed

### 2.1 Authentication Bypass

**Payload used:**
- Username: `admin' #`
- Password: `anything`

**Resulting query:**
```sql
SELECT * FROM users WHERE username='admin' #' AND password='anything'
```

**Explanation:** The `'` after `admin` closes the username string. The `#` character is a MySQL comment marker, which causes the rest of the query (the password check) to be ignored entirely. The database only evaluates `WHERE username='admin'`, which returns a valid row, granting the attacker access without knowing the password.

---

### 2.2 Union-Based Injection

**Payload used:**
- Username: `' UNION SELECT username, password FROM users #`
- Password: `anything`

**Resulting query:**
```sql
SELECT * FROM users WHERE username='' UNION SELECT username, password FROM users #' AND password='anything'
```

**Explanation:** The first SELECT returns no rows (empty username match). The `UNION` operator appends the results of a second SELECT that dumps all usernames and passwords from the `users` table. Since the application displays fetched rows on the page, all credentials are leaked to the attacker.

---

### 2.3 Blind SQL Injection

**Payload used:**
- Username: `' OR 1=1 #`
- Password: `anything`

**Resulting query:**
```sql
SELECT * FROM users WHERE username='' OR 1=1 #' AND password='anything'
```

**Explanation:** The condition `1=1` is always true, so the WHERE clause matches every row in the table. This is a Boolean-based blind injection — the attacker does not need to see the data directly. By observing whether the login succeeds or fails, they can infer information about the database structure and contents character by character.

---

### 2.4 Database Modification Attack

**Payload used:**
- Username: `admin'; UPDATE users SET password='hacked' WHERE username='admin'; #`
- Password: `anything`

**Resulting query (stacked):**
```sql
SELECT * FROM users WHERE username='admin';
UPDATE users SET password='hacked' WHERE username='admin';
#' AND password='anything'
```

**Explanation:** This is a stacked query attack. The semicolon terminates the first SELECT statement, and a second UPDATE statement is injected that directly modifies the admin's password in the database. The `#` comments out the remaining SQL. After this attack, the admin's password was changed from `admin123` to `hacked`, which was verified via MySQL Workbench (see screenshots).

---

## 3. How Attacks Modified the Database

The Database Modification Attack (Section 2.4) directly altered the `users` table:

| Field | Before Attack | After Attack |
|-------|--------------|-------------|
| admin password | `admin123` | `hacked` |

**Evidence:** Screenshots `attack4_before_modification.png` and `attack4_after_modification.png` in the `Screenshots/` directory show the state of the `users` table before and after the attack, as queried from MySQL Workbench.

---

## 4. How Fixes Prevent Attacks

The `secure_app` implements the following defenses:

### 4.1 Prepared Statements (Primary Defense)
```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute([':username' => $username]);
```
Prepared statements separate SQL logic from user data at the database engine level. The `:username` placeholder is never interpreted as SQL code — it is always treated as a literal string value. This completely neutralizes all forms of SQL injection including authentication bypass, UNION injection, blind injection, and stacked queries.

### 4.2 Password Hashing
```php
$hashed_input = hash('sha256', $password);
if ($hashed_input === $user['password']) { ... }
```
Passwords are stored as SHA-256 hashes in the `lab5_secure` database. The application hashes the user's input and compares the hash values in PHP code rather than in the SQL query. This means even if an attacker could somehow read the database, they would only see irreversible hashes, not plaintext passwords.

### 4.3 Input Validation
Empty username or password fields are rejected before any database interaction occurs, reducing the attack surface.

### 4.4 Error Suppression
The secure application never displays SQL error messages to the user. All exceptions are caught and result in a generic "Invalid Username or Password!" message. This prevents attackers from using error-based techniques to probe the database schema.

### 4.5 PDO Instead of MySQLi
The secure application uses PHP Data Objects (PDO) which does not support `multi_query` by default, making stacked query injection impossible even if prepared statements were somehow bypassed.

---

## 5. Summary

| Defense Mechanism | Attacks Prevented |
|---|---|
| Prepared Statements | All SQL Injection types |
| Password Hashing (SHA-256) | Credential theft from DB dumps |
| Input Validation | Empty/malformed input exploitation |
| Error Suppression | Error-based information leakage |
| PDO (no multi_query) | Stacked query / DB modification attacks |
