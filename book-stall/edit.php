<?php
require "includes/auth.php";
require "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id =  ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$book) {
    header("Location: index.php");
    exit;
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $price = trim($_POST["price"]);
    $imagePath = $book["image"];

    if(empty($title) || empty($author) || empty($price)) {
        $error = "Please fill in Title, Author, and Price.";
    } else {
        if(!empty($_FILES["image"]["name"])) {
            $targetDir = "uploads/";
            $fileName = time() . "_" . basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $fileName;
            $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["image"]["tmp_name"]);

            if($check === false || !in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
                $error = "Please upload a valid JPG, JPEG, PNG, or GIF image.";
            } else if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                if(file_exists($book["image"])) {
                    unlink($book["image"]);
                }
                $imagePath = $targetFile;
            } else {
                $error = "Failed to upload new image.";
            }
        }

        if($error === "") {
            $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, price = ?, image = ? WHERE id = ?");
            $stmt->bind_param("ssdsi", $title, $author, $price, $imagePath, $id);
            $stmt->execute();
            $stmt->close();

            header("Location: index.php");
            exit;
        }
    }
}

require "includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Edit Book</h3>
    <a href="index.php" class="btn btn-secondary"></a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if($error) :  ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Book Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book["title"]); ?>" required>
            </div>
            <div class="mb-3">
                <lable class="form-label">Author</lable>
                <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book["author"]); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($book["price"]); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Current Cover</label>
                <img src="<?php echo htmlspecialchars($book["image"]); ?>" alt="Cover" width="65" height="85" class="rounded border object-fit-cover">
            </div>
            <div class="mb-3">
                <label class="form-label">New Cover Image (Optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <button class="btn tbn-primary" type="submit">Update Book</button>
        </form>
    </div>
</div>

<?php
$conn -> close();
require "includes/footer.php";
?>