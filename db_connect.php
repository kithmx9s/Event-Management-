<?php
$servername = "localhost";
$username = "root";      // default XAMPP/WAMP user
$password = "";          // default is empty
$dbname = "student";     // your existing database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
