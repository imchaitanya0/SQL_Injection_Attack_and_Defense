<?php
$host = "127.0.0.1";
$user = "lab5_user";
$password = "lab5password";
$db = "lab5_secure";

try {
    // Using PDO instead of mysqli for better security
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $password);
    
    // Disable error display to the browser (prevents information leakage)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Generic message — never expose internal DB errors to the user
    die("Database connection error. Please contact the administrator.");
}
?>
