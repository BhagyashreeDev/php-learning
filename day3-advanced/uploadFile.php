<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- enctype="multipart/form-data" is required when a form uploads files -->
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" enctype="multipart/form-data">
        <label for="">Select image to upload:</label>
        <input type="file" name="fileToUpload" id="fileToUpload">
        <input type="submit" value="Upload Image" name="submit">
    </form>
</body>
</html>


<?php

if(isset($_POST["submit"])) {

$target_dir = "uploads/";

// Create the uploads folder automatically if it does not exist yet
if(!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// basename() extracts only the filename (prevents directory path injection)
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
// Extract the lowercase file extension (e.g. "jpg", "png")
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Verify the uploaded temp file is a real image (returns false if not an image)
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
        echo "<br>File is an image - ".$check["mime"].".";
        $uploadOk = 1;
    } else {
        echo "<br>File is not an image.";
        $uploadOk = 0;
    }

    // Prevent overwriting an existing file with the same name
    if(file_exists($target_file)) {
        echo "<br>Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Limit file size to 5,000,000 bytes (~5 MB)
    if($_FILES["fileToUpload"]["size"] > 5000000) {
        echo "<br>Sorry you file is > 5000000";
        $uploadOk = 0;
    }

    // Allow only specific image extensions
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "<br>Sorry only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Only move the file from PHP's temp folder to uploads/ if all checks passed
    if($uploadOk == 0) {
        echo "<br>Sorry, your file was not uploaded.";
    } else {
        if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "<br>The file " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.";
        } else {
            echo "<br>Sorry, there was an error uploading your file.";
        }
    }


}

?>