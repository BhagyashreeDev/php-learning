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

// Prepared statement: ? placeholders prevent SQL injection and let us reuse the same query
$sql = "INSERT INTO Employee (firstname, lastname, email) VALUES (?, ?, ?)";

if($stmt = $conn->prepare($sql)) {
    // "sss" means 3 string parameters (i = integer, d = double, s = string, b = blob)
    $stmt -> bind_param("sss", $firstname, $lastname, $email);

  // Set values and execute multiple times without re-parsing the SQL
  $firstname = "John";
  $lastname = "Doe";
  $email = "john@example.com";
  $stmt->execute();

  $firstname = "Mary";
  $lastname = "Moe";
  $email = "mary@example.com";
  $stmt->execute();

  $firstname = "Julie";
  $lastname = "Dooley";
  $email = "julie@example.com";
  $stmt->execute();
  echo "New records created successfully";
  $stmt -> close();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn -> close();
?>