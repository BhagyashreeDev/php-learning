<?php
// Cookies are only available in $_COOKIE on the NEXT request after setcookie().
// First load: set a test cookie and redirect once (?checked=1) so the browser sends it back.
if (!isset($_GET["checked"])) {
    // Use a future timestamp (time() + 3600 = 1 hour). Note: time() - 3600 deletes a cookie.
    setcookie("test_cookie", "test", time() + 3600, "/");
    header("Location: " . $_SERVER["PHP_SELF"] . "?checked=1");
    exit;
}
echo "<br>".$_SERVER['PHP_SELF'];
?>

<html>
    <body>
        <?php
        // After the redirect, if the browser sent test_cookie back, cookies are enabled
        if(isset($_COOKIE["test_cookie"])) {
            echo "Cookies are enabled.";
        } else {
            echo "Cookies are disabled.";
        }
        ?>
    </body>
</html>