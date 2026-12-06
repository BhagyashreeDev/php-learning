<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;

// Pass empty string "" for database name since we are creating a new database
$conn = mysqli_connect($servername, $username, $password, "", $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Run SQL to create a new database named phpDB
$sql = "CREATE DATABASE phpDB";
if(mysqli_query($conn, $sql)) {
    echo "Database created successfully";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}

mysqli_close($conn);
?>