<?php
    // Start or resume the session before any HTML output
    session_start();

    // Save user data in $_SESSION (stored on server, linked via PHPSESSID cookie)
    $_SESSION["username"] = "Bhagya";
    $_SESSION["role"] = "Student";
?>

<html>
    <body>
        <h2>Session Started</h2>
        <p>Session variables are set.</p>
        <a href="session_get.php"> Go to page 2(Read Session)</a>
    </body>
</html>