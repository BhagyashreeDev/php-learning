<?php
$x = "Vijay";
$y = "Kumar";

// Dot (.) concatenates (joins) strings together -> "VijayKumar"
$z = $x . $y;
echo $z . "<br>";

// Add a space explicitly between variables -> "Vijay Kumar"
echo $x . " " . $y . "<br>";

// Double quotes interpolate variables directly -> "Vijay Kumar"
echo "$x $y" . "<br>";

?>