<?php
require "includes/auth.php";
require "db.php";
$error = "";
$title = $author = $price = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $price = trim($_POST["price"]);

    if(empty($title) || empty($author) || empty($price)) {
        $error = "Please fill in Title, Author, and Price.";
    } else if(empty($_FILES["image"]["name"])) {
        $error = "Please select a book cover image.";
    } else {
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;
        $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        
        if($check === false) {
            $error = "Uploaded file is not a valid image.";
        } else if (!in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        } else if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO books (title, author, price, image) VALUES(?, ?, ?, ?)");
            $stmt->bind_param("ssds", $title, $author, $price, $targetFile);
            $stmt->execute();
            $stmt->close();

            // and prevents duplicate inserts if you refresh, Redirect immediately to index.php
            header("Location: index.php");
            exit;
        } else {
            $error = "Failed to upload image.";
        }
    }
}

// it's simply because PHP refuses to redirect if any HTML was already printed above it.
require "includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Add New Book</h3>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Book Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($author); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Cover Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Book</button>
        </form>
    </div>
</div>

<?php
$conn->close();
require "includes/footer.php";
?>