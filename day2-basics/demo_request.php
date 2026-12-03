<?php
// Check that the page was reached via a POST form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // $_REQUEST collects form data sent from <input name="fname">
    $name = htmlspecialchars($_REQUEST['fname']);
    if (empty($name)) {
        echo "Name is empty";
    } else {
        echo "Hello, ".$name;
    }
}

?>