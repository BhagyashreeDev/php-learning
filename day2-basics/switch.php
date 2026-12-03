<?php
// switch compares one variable against multiple values (uses loose == comparison)
$favcolor = "pink";
switch($favcolor) {
    case "red":
        echo "My color is red";
        break; // break prevents falling through into the next case
    case "blue":
        echo "My color is blue";
        break;
    default:
        // default runs if none of the cases above matched
        echo "I am colorless";
}

?>