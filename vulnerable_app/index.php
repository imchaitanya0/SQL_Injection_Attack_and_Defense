<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vulnerable Application - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>INSECURE APP</h2>
        <form action="authentication.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <?php
            // Simple error handling
            if (isset($_GET['error'])) {
                echo "<p class='error'>Invalid Username or Password!</p>";
            }
        ?>
    </div>
</body>
</html>
