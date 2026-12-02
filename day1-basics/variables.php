<?php
/*
A variable declared outside a function has a GLOBAL SCOPE and can only be accessed outside a function
A variable declared within a function has a LOCAL SCOPE and can only be accessed within that function
Normally, when a function finishes executing, all of its variables are deleted. However, sometimes we want a local variable NOT to be deleted. To achieve this, use the static keyword when you first declare the variable.
The global keyword is used to access a global variable from within a function.
To do this, use the global keyword before the variables (inside the function).
PHP also stores all global variables in an array called $GLOBALS[index]. The index holds the name of the variable. This array is also accessible from within functions and can be used to update global variables directly.

*/


# Global Scoped Variable
echo "<h1>Global Scope Variables</h1>";
$x = 5; // Declared outside any function -> global scope
echo "Accessing outside the function -> The value of x is: $x";

function myFunc1() {
    // Error/Notice: $x is not defined in local scope (global $x is not visible here)
    echo "Accessing inside the function -> The value of x is: $x";
}
myFunc1();

# Local Scoped Variable
echo "<h1>Local Scope Variables</h1>";
function myFunc2() {
    $y = 10; // Declared inside function -> local scope, deleted after function ends
    echo "Accessing inside the function -> The value of y is: $y";
}
myFunc2();
// Error/Notice: $y does not exist outside myFunc2()
echo "Accessing outside the function -> The value of y is: $y";

# Static Scope Variable
echo "<h1>Static Scope Variables</h1>";
function myFunc3() {
    // static keeps $z's value between function calls instead of resetting to 100
    static $z = 100;
    echo "$z<br>";
    $z++; // Increments $z by 1 after printing
}
myFunc3(); // Prints 100
myFunc3(); // Prints 101
myFunc3(); // Prints 102

# global Keyword
echo "<h1>global Keyword</h1>";
$p = 10;
$q = 20;
echo "p value is: $p<br>";
echo "q value is: $q<br>";

function myFunc4() {
    // global imports outer variables $p and $q into this function's scope
    global $p, $q;
    $r = $p + $q; // $r is local to myFunc4()
    echo "r value after addition inside the function is: $r<br>";
}
myFunc4();


# $GLOBALS array
// Note: use single quotes so $GLOBALS[index] is printed as literal text, not evaluated
echo "<h1>$GLOBALS[index]</h1>";
$name = "Bhagya";
$age = "78";

function myFunc5() {
    // $GLOBALS['roll'] creates/updates a global variable $roll directly from inside the function
    $GLOBALS["roll"] = $GLOBALS["name"] . "-" . $GLOBALS["age"];
}

myFunc5();
// $roll is now available in global scope because myFunc5() set $GLOBALS["roll"]
echo "Roll is: $roll";



?>