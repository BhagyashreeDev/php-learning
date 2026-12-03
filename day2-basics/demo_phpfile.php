<html>
    <body>
        <?php
        // $_GET reads query parameters from the URL (?subject=PHP&web=W3schools.com)
        // htmlspecialchars() prevents XSS by escaping special HTML characters
        $subject = htmlspecialchars($_GET['subject']);
        $web = htmlspecialchars($_GET['web']);
        echo "Study $subject at $web";
        ?>
    </body>
</html>