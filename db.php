<?php
// Database configuration
$servername = "sql103.infinityfree.com
";   // usually "localhost"
$username   = "if0_41053132";        // your MySQL username
$password   = "";            // your MySQL password
$dbname     = "if0_41053132_mysite"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
