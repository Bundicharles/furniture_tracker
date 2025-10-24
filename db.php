<?php
$host = "sql113.infinityfree.com"; // Your MySQL Hostname (from InfinityFree)
$user = "if0_40244148";            // Your MySQL Username
$pass = "Charlesmick";  // Replace with your actual MySQL password
$dbname = "if0_40244148_furniture_tracker"; // Your Database Name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional success message (for testing)
// echo "Connected successfully!";
?>
