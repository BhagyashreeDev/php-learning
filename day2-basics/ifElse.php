<?php
// Simple if statement: runs block only when condition is true
if (5 > 3) {
    echo "Yes 5 > 3.<br>";
}

// if...else: runs else block when condition is false
if (7 > 10) {
    echo "Good day.<br>";
} else {
    echo "Bad day.<br>";
}

// if...elseif...else: checks multiple conditions in order
// date("H") returns the current hour in 24-hour format (00 to 23)
$t = date("H");
if ($t < "10") {
    echo "Good Morning.<br>";
} elseif($t < "20") {
    echo "Good Afternoon.<br>";
} else {
    echo "Good Night.<br>";
}

// Ternary operator (shorthand if...else): condition ? value_if_true : value_if_false
$a = 10;
$b = $a > 5 ? "Hello" : "Bye";
echo $b;

?>