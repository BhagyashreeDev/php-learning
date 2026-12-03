<?php
$name = "Vijay Kumar";

// strlen() returns total number of characters (including spaces) -> 11
echo strlen($name)."<br>";

// str_word_count() returns the number of words -> 2
echo str_word_count($name)."<br>";

// strpos() returns the 0-based position of the first match (6), or false if not found
echo strpos($name, "Kumar")."<br>";
?>