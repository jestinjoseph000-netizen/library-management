<?php
$servername = "127.0.0.1";
$username = "root";
$password = ""; 
$dbname = "library_db";
$port = 3306; // Default MariaDB/MySQL port in WAMP

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>