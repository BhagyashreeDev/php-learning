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

// WHERE filters rows to only those matching lastname = 'Kumar'
$sql = "SELECT id, firstname, lastname FROM Employee WHERE lastname='Kumar'";
$result = $conn->query($sql);

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
    }

    // echo "<table><tr><th>ID</th><th>Name</th></tr>";
  // output data of each row
//   while($row = $result->fetch_assoc()) {
//     echo "<tr><td>".$row["id"]."</td><td>".$row["firstname"]." ".$row["lastname"]."</td></tr>"; }
} else {
    echo "0 results";
}

$conn->close();

?>