<?php
require "includes/auth.php";
require "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if($id > 0) {
    $stmt = $conn->prepare("SELECT image FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if($row && !empty($row["image"]) && file_exists($row["image"])) {
        unlink($row["image"]);
    } 

    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: index.php");
exit;


?>