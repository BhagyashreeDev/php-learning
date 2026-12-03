<?php
// Type casting converts a value from one data type to another
$a = 5;
$b = 67.8;
$c = "Hello";
$d = true;
$e = NULL;

// Cast int to string -> "5"
$a = (string) $a;
var_dump($a);

// Cast non-numeric string to int -> 0
$c = (int) $c;
var_dump($c);

// Cast boolean to array -> [0 => true]
$d = (array) $d;
var_dump($d);

// Cast scalar float to object -> stdClass with property scalar = 67.8
$b = (object) $b;
var_dump($b);

?>