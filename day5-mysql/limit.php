<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "myDB";

// Connect to myDB
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// LIMIT 4 returns at most 4 rows; OFFSET 1 skips the first row (starts at row 2)
$sql = "SELECT * FROM Employee LIMIT 4 OFFSET 1";
$result = $conn->query($sql);

// num_rows checks how many rows were returned
if($result->num_rows > 0) {
    // fetch_assoc() returns the next row as an associative array, or null when done
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
    }
} else {
    echo "0 results";
}
?>