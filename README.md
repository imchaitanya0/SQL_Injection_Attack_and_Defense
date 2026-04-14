# Lab 5: SQL Injection Attack and Defense

**Course:** System and Network Security (CS5.470)  
**Group Number:** 7

## Project Structure

```
7_lab5/
├── vulnerable_app/       # Intentionally insecure login application
│   ├── index.php         # Login page
│   ├── authentication.php # Vulnerable SQL query
│   ├── connection.php    # MySQL connection
│   └── style.css         # Styling
├── secure_app/           # Hardened login application
│   ├── index.php         # Login page
│   ├── authentication.php # Prepared statements + hashed passwords
│   ├── connection.php    # PDO connection with error suppression
│   └── style.css         # Styling
├── Screenshots/          # Attack proof screenshots
├── setup_vulnerable_db.sql  # DB setup for vulnerable app
├── setup_secure_db.sql      # DB setup for secure app (hashed passwords)
├── SECURITY.md           # Detailed attack/defense analysis
└── README.md             # This file
```

## Setup Instructions

### 1. Database Setup
1. Open MySQL Workbench and connect to your local MySQL server.
2. Run `setup_vulnerable_db.sql` to create the `lab5` database (plaintext passwords).
3. Run `setup_secure_db.sql` to create the `lab5_secure` database (SHA-256 hashed passwords).

### 2. Running the Vulnerable Application
```bash
php -S localhost:8000 -t vulnerable_app
```
Open http://localhost:8000 in your browser.  
Test login: `user1` / `pass1`

### 3. Running the Secure Application
```bash
php -S localhost:8001 -t secure_app
```
Open http://localhost:8001 in your browser.  
Test login: `user1` / `pass1`

## Database Credentials
- **Host:** 127.0.0.1
- **User:** lab5_user
- **Password:** lab5password
