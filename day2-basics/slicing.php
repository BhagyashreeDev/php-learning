<?php
$x = "Vijay Kumar!";

// substr(string, start, length): start at index 6, take 5 chars -> "Kumar"
echo substr($x, 6, 5)."<br>";

// Omit length: start at index 6 to the end -> "Kumar!"
echo substr($x, 6)."<br>";

// Negative start: count 6 chars from the end, take 5 chars -> "Kumar"
echo substr($x, -6, 5)."<br>";

// Negative length: start at index 6, stop 2 chars before the end -> "Kuma"
echo substr($x, 6, -2)."<br>";

// Use backslash (\") to include double quotes inside a double-quoted string
$x = "Hi I am \"Backy King\" from south.";
echo $x."<br>";
?>