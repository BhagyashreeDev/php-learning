<?php
require "db.php";
require "includes/book_queries.php";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$sort = isset($_GET["sort"]) ? $_GET["sort"] : "newest";

$result = getBooks($conn, $search, $sort);

require "includes/book_rows.php";

$conn->close();

?>