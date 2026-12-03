<?php
$x = "Vijay Kumar";

// Convert to uppercase -> "VIJAY KUMAR"
echo strtoupper($x).'<br>';

// Convert to lowercase -> "vijay kumar"
echo strtolower($x)."<br>";

// Replace all occurrences of "Kumar" with "Dashmi" -> "Vijay Dashmi"
echo str_replace("Kumar", "Dashmi", $x)."<br>";

// Reverse the string -> "ramuK yajiV"
echo strrev($x)."<br>";

// Remove whitespace from both ends of the string
echo trim($x)."<br>";

// Split string into an array using space (" ") as the separator
$y = explode(" ", $x);
// print_r() prints arrays in human-readable form
print_r($y);
?>