<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "myDB";

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert multiple rows in a single INSERT query
$sql = "INSERT INTO Employee(firstname, lastname, email) VALUES('Vijay', 'Kumar', 'vijay@gmail.com'),
('Mary', 'Moe', 'mary@example.com'),
('Julie', 'Dooley', 'julie@example.com')";

if($conn->query($sql) === TRUE) {
    // insert_id returns the auto-generated ID (for multi-row insert, it returns the first inserted row's ID)
    $last_id = $conn->insert_id;
    echo "<br>New record created successfully. Last inserted ID is: " . $last_id;
    echo "<br>New record created successfully.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>