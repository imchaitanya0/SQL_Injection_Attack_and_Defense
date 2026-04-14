<?php
// Report all errors to help with debugging the Blind SQL and error messages
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('connection.php');

$username = $_POST['username'];
$password = $_POST['password'];

// ==========================================
// INTENTIONALLY VULNERABLE QUERY 
// Explicitly required by the assignment PDF
// ==========================================
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";

// We use multi_query instead of query. This is a crucial technical choice!
// Modern PHP's mysqli_query() actively prevents stacked queries (e.g. SELECT ... ; UPDATE ...). 
// By using multi_query, we allow the MANDATORY database modification attack to actually execute.
if (mysqli_multi_query($conn, $sql)) {
    
    // Retrieve the first result set (the SELECT part)
    if ($result = mysqli_store_result($conn)) {
        
        if (mysqli_num_rows($result) > 0) {
            echo "<h1>Authentication Passed!</h1>";
            echo "<p>Welcome to the private dashboard.</p>";
            
            // To fulfill the "Union-Based Injection" requirement in the assignment,
            // we must actually display the data fetched from the database on the screen.
            echo "<h3>Data Extracted:</h3>";
            echo "<table border='1' cellpadding='10'>";
            echo "<tr><th>Username</th><th>Password</th></tr>";
            
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>" . htmlspecialchars($row['password']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<br><a href='index.php'>Go Back</a>";
            
        } else {
            // Failed login
            header("Location: index.php?error=1");
            exit();
        }
        mysqli_free_result($result);
        
    } else {
        // This handles cases where logic evaluated but no rows returned
        echo "<h1>Query executed, but no result set was returned.</h1>";
    }
} else {
    // Fulfills the requirement to intentionally leak SQL errors to the user 
    // This is vital for debugging Error-Based and Blind SQL injections!
    echo "<h1>Fatal SQL Error!</h1>";
    echo "<p>Error details: " . mysqli_error($conn) . "</p>";
}

// Flush the rest of the multi-query queue to prevent connection stalling 
// (e.g., executing the UPDATE portion of the payload quietly in the background).
while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
    if ($res = mysqli_store_result($conn)) {
        mysqli_free_result($res);
    }
}
?>
