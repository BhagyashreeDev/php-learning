<?php
require "db.php";
require "includes/header.php";

// $sql = "SELECT * FROM books ORDER BY id DESC";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$sort = isset($_GET["sort"]) ? $_GET["sort"] : "newest";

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
        $sort = "newest";
}

if($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY $orderBy");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM books ORDER BY $orderBy");
}

// $result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Book Inventory</h3>
    <a href="add.php" class="btn btn-primary">+ Add New Book</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search by title of the book or author..." value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-4">
        <select name="sort" class="form-select">
            <option value="newest" <?php if($sort == "newest") echo "selected"; ?>>Newest First</option>
            <option value="price_asc" <?php if($sort == "price_asc") echo "selected"; ?>>Price: Low to High</option>
            <option value="price_desc" <?php if($sort == "price_desc") echo "selected"; ?>>Price: High to Low</option>
            <option value="title_asc" <?php if($sort == "title_asc") echo "selected"; ?>>Title: A to Z</option>
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
        <?php if($search !== "" || $sort !== "newest"): ?>
            <a href="index.php" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if($result && $result->num_rows > 0) : ?>
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <!-- src="uploads/17335012_book.jpg"  is a varchar but act as location of image -->
                            <img src="<?php echo htmlspecialchars($row["image"]); ?>" alt="cover" width="55" height="75" class="rounded border object-fit-cover">
                        </td>
                        <td><?php echo htmlspecialchars($row["title"]); ?></td>
                        <td><?php echo htmlspecialchars($row["author"]); ?></td>
                        <td>Rs. <?php echo number_format((float)$row["price"], 2); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('DELETE this book?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>
            <p class="text-muted mb-0">No books added yet. Click <strong>+ Add New Book</strong> to add one.</p>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
require "includes/footer.php";
?>