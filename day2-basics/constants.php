<?php
// Constants have no $ prefix and are automatically global

function myFunc() {
    // define() works inside functions and creates a global constant
    define("FLOWER", "My name is Lilly.");
}
myFunc();
echo FLOWER."<br>";

// const creates a compile-time constant (only at top level or inside classes, not inside functions)
const pi = "3.147";
echo pi."<br>";

// define() can also store an array constant (since PHP 7)
define("CARS", array("Volvo", "BMW", "Toyota"));
echo CARS[1]; // Outputs "BMW"

?>