<?php
    // Resume the session first before clearing/destroying it
    session_start();

    session_unset();   // Clear all $_SESSION variables in the current script
    session_destroy(); // Delete the session data file on the server
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Logged Out</h2>
    <p>Session has been destroyed.</p>
    <a href="session_get.php"> Try Reading Session Again</a>
    <a href="session_set.php">Start New Session</a>
</body>
</html>