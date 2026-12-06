<?php
// MySQLi (Procedural) connection example
$servername = "127.0.0.1";
$username   = "root";
$password   = ""; // Default XAMPP password is empty
$dbname     = "mydb";
$port       = 3307; // XAMPP MySQL port (3306 is used by MySQL80 on this PC)

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully using MySQLi (Procedural)!";

// Close connection
mysqli_close($conn);
?>
