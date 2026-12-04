<?php
// setcookie() MUST be called before any HTML output (it sends an HTTP response header)
// Syntax: setcookie(name, value, expire_timestamp, path)
$cookie_name = "username";
$cookie_value = "Vijay Kumar";
// setcookie($cookie_name, $cookie_value, time() - 3600 , "/"); // Past timestamp deletes the cookie
// Future timestamp (time() + 3600 = 1 hour from now); "/" makes it available across the whole site
setcookie($cookie_name, $cookie_value, time() + 3600 , "/");

?>

<html>
    <body>
        <?php
        // Note: $_COOKIE is empty on the very first visit; refresh once to see the saved cookie
        if (isset($_COOKIE[$cookie_name])) {
            echo "Cookie '" . $cookie_name . "' is set!<br>";
            echo "Value is: " . htmlspecialchars($_COOKIE[$cookie_name]);
        } else {
            echo "Cookie named '" . $cookie_name . "' is not set!<br>";
        }
        ?>
    </body>
</html>