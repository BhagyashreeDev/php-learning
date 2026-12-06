<?php
require "db.php";
require "includes/header.php";

$sql = "SELECT * FROM books ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Book Inventory</h3>
    <a href="add.php" class="btn btn-primary">+ Add New Book</a>
</div>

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