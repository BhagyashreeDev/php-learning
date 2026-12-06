<?php
// PDO (PHP Data Objects) connection example - works across 12+ database types
$servername = "127.0.0.1";
$username   = "root";
$password   = ""; // Default XAMPP password is empty
$dbname     = "mydb";
$port       = 3307; // XAMPP MySQL port (3306 is used by MySQL80 on this PC)

try {
    // DSN (Data Source Name) tells PDO the driver, host, port, and database
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname", $username, $password);

    // Enable exceptions so database errors are caught in the catch block
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully using PDO!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

// Close connection
$conn = null;
?>
