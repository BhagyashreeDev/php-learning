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

// SELECT fetches columns from Employee
$sql = "SELECT id, firstname, lastname FROM Employee";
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

// Note: $result pointer is now at the end; call $result->data_seek(0) before looping again
if ($result->num_rows > 0) {
  echo "<table><tr><th>ID</th><th>Name</th></tr>";
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "<tr><td>".$row["id"]."</td><td>".$row["firstname"]." ".$row["lastname"]."</td></tr>";
  }
  echo "</table>";
} else {
  echo "0 results";
}

$conn->close();

?>