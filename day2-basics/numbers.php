<?php
$a = 5;
$b = 6.78;
$c = "90";

var_dump($a);
var_dump($b);
var_dump($c);

// is_int() checks if a variable is an integer -> true for 5, false for 6.78
var_dump(is_int($a));
var_dump(is_int($b));

// acos(8) is invalid (domain is -1 to 1), so it returns float(NAN) (Not a Number)
$x = acos(8);
var_dump($x);
// is_nan() returns true if the value is Not a Number
var_dump(is_nan($x));

// is_numeric() returns true for numbers and numeric strings like "90"
var_dump(is_numeric($c));
// intval() converts a numeric string or float to an integer -> 90
echo intval($c);

?>