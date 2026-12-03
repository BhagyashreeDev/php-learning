<?php
// Both double and single quotes can create strings
echo "Hello<br>";
echo 'Hello<br>';

$x = "Vijay";
// Double quotes replace $x with its value ("Hello Vijay")
echo "Hello $x<br>";
// Single quotes print $x literally ("Hello $x")
echo 'Hello $x<br>';

// Double quotes also interpret escape sequences like \n (newline) and \t (tab) in raw/source output
echo "<br> Hello $x\n";
echo "<br> \t How are you $x?\n";

// Single quotes print \n and \t literally instead of interpreting them
echo '<br> Hello $x\n';
echo '<br> \t How are you $x?\n';

?>