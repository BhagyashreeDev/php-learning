<?php
$cars = array("Volvo", "BMW", "Toyota");

// array_splice(array, offset, length) removes 1 item at index 1 ("BMW") and re-indexes remaining items
array_splice($cars, 1, 1);
var_dump($cars); // [0 => "Volvo", 1 => "Toyota"]

echo "<br>";

// unset() removes item at index 1 ("Toyota") without re-indexing
unset($cars[1]);
var_dump($cars); // [0 => "Volvo"]

echo "<br>";

// array_pop() removes the last item ("Volvo") from the array
array_pop($cars);
var_dump($cars); // [] (empty array)

?>