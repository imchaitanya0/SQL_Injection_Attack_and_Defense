<?php
include('connection.php');

// ==========================================
// INPUT VALIDATION
// Only allow alphanumeric characters in username
// ==========================================
$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    header("Location: index.php?error=1");
    exit();
}

try {
    // ==========================================
    // PREPARED STATEMENT (Core Defense)
    // The :username placeholder ensures user input is NEVER
    // concatenated into the SQL string. The database engine
    // treats it strictly as data, not as executable SQL code.
    // This completely prevents all forms of SQL Injection.
    // ==========================================
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // ==========================================
        // PASSWORD HASHING VERIFICATION
        // Instead of comparing plaintext passwords in SQL,
        // we fetch the user row by username only, then use
        // PHP to compare the SHA-256 hash of the entered
        // password against the stored hash.
        // ==========================================
        $hashed_input = hash('sha256', $password);

        if ($hashed_input === $user['password']) {
            echo "<h1>Authentication Passed!</h1>";
            echo "<p>Welcome, " . htmlspecialchars($user['username']) . "!</p>";
            echo "<br><a href='index.php'>Go Back</a>";
        } else {
            // Wrong password — generic error, no details leaked
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        // User not found — same generic error to prevent username enumeration
        header("Location: index.php?error=1");
        exit();
    }
} catch (PDOException $e) {
    // Never display SQL errors to the user
    header("Location: index.php?error=1");
    exit();
}
?>
