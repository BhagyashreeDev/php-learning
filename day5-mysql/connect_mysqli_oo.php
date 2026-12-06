<?php
// MySQLi (Object-Oriented) connection example
$servername = "127.0.0.1";
$username   = "root";
$password   = ""; // Default XAMPP password is empty
$dbname     = "mydb";
$port       = 3307; // XAMPP MySQL port (3306 is used by MySQL80 on this PC)

// Create connection object
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully using MySQLi (Object-Oriented)!";

// Close connection
$conn->close();
?>
