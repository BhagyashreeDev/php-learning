<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "myDB";

// Connection setup to myDB (ready for SELECT query)
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>