<?php
// Initialize error and input variables as empty to avoid undefined variable notices on first load
$nameErr = $emailErr = $genderErr = $websiteErr = "";
$name = $email = $gender = $comment = $website = "";

// Run validation only after the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) $nameErr = "Name is required.";
    else $name = test_input($_POST["name"]);

    if (empty($_POST["email"])) $emailErr = "Email is required.";
    else $email = test_input($_POST["email"]);

    if (empty($_POST["website"])) $website = "";
    else $website = test_input($_POST["website"]);

    if (empty($_POST["gender"])) $genderErr = "Gender is required.";
    else $gender = test_input($_POST["gender"]);

    if (empty($_POST["comment"])) $comment = "";
    else $comment = test_input($_POST["comment"]);
}

// Sanitize user input: trim whitespace, remove backslashes, and escape HTML to prevent XSS
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h2>PHP Form Validation Example</h2>
    <p><span class="error">* required field</span></p>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <label for="">Name</label>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <span class="error">* <?php echo $nameErr; ?> </span>
        <br><br>

        <label for="">Email</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="error">* <?php echo $emailErr; ?> </span>
        <br><br>

        <label for="">Gender</label>
        <input type="radio" name="gender" value="female" <?php if(isset($gender) && $gender=="female") echo "checked"; ?>>Female
        <input type="radio" name="gender" value="male" <?php if(isset($gender) && $gender == "male") echo "checked"; ?>>Male
        <input type="radio" name="gender" value="other" <?php if(isset($gender) && $gender == "other") echo "checked"; ?>>Other
        <span class="error">* <?php echo $genderErr; ?></span>
        <br><br>

        <label for="">Website</label>
        <input type="text" name="website" value="<?php echo $website; ?>">
        <span class="error">* <?php echo $websiteErr; ?></span>
        <br><br>

        <label for="">Comment</label>
        <textarea name="comment" rows="5" cols="40">
            <?php echo $comment; ?>
        </textarea>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>


    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h3> Your Input: </h3>";
        echo "Name: $name<br>";
        echo "Email: $email<br>";
        echo "Gender: $gender<br>";
        echo "Website: $website<br>";
        echo "Comment: $comment<br>";
    }
    ?>
</body>
</html>