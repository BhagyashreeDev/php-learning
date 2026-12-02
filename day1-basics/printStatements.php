<?php
// echo outputs one or more strings and has no return value
echo "Hello<br>";
echo("Hello<br>");
// echo can take multiple comma-separated values (print cannot)
echo "Master ", "OOGWAY ", "-Kung Fu Panda.";

$txt1 = "Learn PHP";
$txt2 = "Its good.";

// Double quotes evaluate variables directly inside the string
echo "<h2>$txt1</h2><br>";
// Single quotes treat text literally; use dot (.) to join variables
echo 'Hi '.$txt1.'<br>';

// print outputs a single string and always returns 1
print "Hi<br>";
print("Hi<br>");
print "Master OOGWAY";

print "<h3>$txt2</h3>";
print '<h3>Hi '.$txt2.'</h3>';
?>