<?php
function getBooks($conn, $search, $sort) {
    switch($sort) {
    case "price_asc":
        $orderBy = "price ASC";
        break;
    case "price_desc":
        $orderBy = "price DESC";
        break;
    case "title_asc":
        $orderBy = "title ASC";
        break;
    default:
        $orderBy = "id DESC";
}
if ($search !== "") {
    $like = "%" . $search . "%";
    $sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY $orderBy";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM books ORDER BY $orderBy");
}
return $result;
}

?>