<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "myDB";

// Connect to the existing myDB database using MySQLi Object-Oriented
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Employee table: id auto-increments as primary key; reg_date updates automatically on insert/update
$sql = "
CREATE TABLE Employee (
id INT(6) AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(30) NOT NULL,
lastname VARCHAR(30) NOT NULL,
email VARCHAR(50),
reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)
";

if($conn->query($sql) === TRUE) {
    echo "Table created successfully" ;
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();


?>