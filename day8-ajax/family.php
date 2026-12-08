<?php

$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "myDB";


    // Cast ?q= to an integer and fetch the matching Employee using a prepared statement
    $q = intval($_GET['q']);
    $conn = new mysqli($servername, $username, $password, $dbname, $port);

    if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM Employee WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $q);
$stmt->execute();
$result = $stmt->get_result();

// Return an HTML table snippet that ajaxDB.php injects into #txtHint
echo "<table>
<tr>
<th>Id</th>
<th>FirstName</th>
<th>LastName</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['firstname'] . "</td>";
    echo "<td>" . $row['lastname'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$stmt->close();
$conn->close();
?>