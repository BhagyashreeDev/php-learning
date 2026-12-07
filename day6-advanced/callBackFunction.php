<?php
// A callback is a function passed as an argument to another function
// Named Function as a Callback
function myfunction($n) {
    return $n * $n;
}

$numbers = [100, 200, 300, 400, 500];
// array_map() applies myfunction() to every element and returns a new array
print_r(array_map("myfunction", $numbers));

// Anonymous Function (closure) as a Callback - defined inline without a name
echo "<br>";

$items = [112, 34, 56, 67];
$res = array_map(function($n) {return $n * $n;}, $items);
print_r($res);

echo "<br>";
// User-defined functions can also accept a callback name and invoke it via $format($str)
function exclaim($str) {
    return $str . "! ";
}

function ask($str) {
    return $str . "? ";
}

function printFormatted($str, $format) {
    echo $format($str); // Calls exclaim($str) or ask($str) dynamically
}

printFormatted("Hello world", "exclaim");
printFormatted("Hello world", "ask");

?>