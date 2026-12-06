<?php
// Resume the existing session so $_SESSION is populated from the server
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Read & Modify Session</h2>
    <?php
    // Always check isset() before reading $_SESSION in case the session has not started or was destroyed
    if(isset($_SESSION["username"])) {
        echo "Username: " . $_SESSION["username"] . "<br>";
        echo "Role: " . $_SESSION["role"] . "<br><br>";

        // Overwrite an existing session variable directly
        $_SESSION["role"] = "Developer";
        echo "Updated Role to Developer. Refresh this page to see it!<br><br>";

        echo "Full \$_SESSION array:<br>";
        print_r($_SESSION);
    } else {
        echo "No session data found.";
    }
    ?>
    <br><br>
    <a href="session_logout.php">Logout (Destroy Session)</a>
</body>
</html>