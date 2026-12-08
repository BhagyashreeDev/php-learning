<?php
require "db.php";
require "includes/header.php";
require "includes/book_queries.php";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$sort   = isset($_GET["sort"]) ? $_GET["sort"] : "newest";
$result = getBooks($conn, $search, $sort);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Book Inventory</h3>
    <a href="add.php" class="btn btn-primary">+ Add New Book</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-6">
        <input type="text" id="searchInput" name="search" class="form-control" placeholder="Search by title of the book or author..." value="<?php echo htmlspecialchars($search); ?>" onkeyup="loadBooks()">
    </div>
    <div class="col-md-4">
        <select id="sortSelect" name="sort" class="form-select" onchange="loadBooks()">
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
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookTableBody">
                <?php require "includes/book_rows.php"; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $conn->close(); ?>

<script>
    function loadBooks() {
        var search = document.getElementById("searchInput").value;
        var sort = document.getElementById("sortSelect").value;

        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if(this.readyState == 4 && this.status == 200) {
                document.getElementById("bookTableBody").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET", "search_books.php?search="+encodeURIComponent(search)+"&sort="+encodeURIComponent(sort), true);
        xmlhttp.send();
    }
</script>


<?php require "includes/footer.php"; ?>