<?php
// strict_types=1 enforces exact scalar types for function arguments and return values
declare(strict_types=1);

// Pass by value: function receives a copy; original variable is not changed
function myFunc1($fname) {
    echo "My name is $fname.<br>";
}
myFunc1("Vijay");

// Pass by reference (&$fname): function modifies the original $fname variable directly
function myFunc2(&$fname) {
    $fname = $fname . "Kumar";
    echo "My name is $fname.<br>";
}
$fname = "Vijay";
myFunc2($fname); // $fname outside the function is now "VijayKumar"

// Variadic function (...$x): accepts any number of arguments as an array
// ": int" specifies that the function must return an integer
function sumOfArray(...$x) : int{
    $len = count($x);
    $sum = 0;
    for($i=0; $i<$len; $i++) {
        $sum += $x[$i];
    }
    return $sum;
}

$a = sumOfArray(5, 6, 7, 3, 2); // Returns 23
echo "$a<br>";

?>