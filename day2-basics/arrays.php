<?php
// Arrays can mix different types, including nested arrays
$myarr = array(24, "Hello", ["apples", "bananas"]);
// count() returns the number of top-level elements -> 3
echo count($myarr)."<br>";

// Indexed array: 0-based numeric keys (0 => "Volvo", 1 => "BMW", 2 => "Toyota")
$cars = array("Volvo", "BMW", "Toyota");
var_dump($cars);
echo "<br>$cars[2]";

// Update an element by its index
$cars[2] = "WagonR";
echo "<br>$cars[2]";

foreach($cars as $car) {
    echo "<br>$car";
}

// Associative array: uses named keys instead of numbers
$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
// Add a new key-value pair
$car["color"] = "Red";
var_dump($car);
echo "<br>".$car["year"];

foreach($car as $key => $value) {
    echo "<br>".$key.":".$value;
}

// Variable function call: storing a function name in an array and calling it with ()
function myFunc1() {
    echo "<br>Hello i am function1!";
}
$arr1 = array("Volvo", 15, "myFunc1");
$arr1[2](); // Calls myFunc1()

function myFunc2() {
    echo "<br> Hello i am function2!";
}
$arr2 = array("car"=>"Volvo", "age"=>15, "message"=>"myFunc2");
$arr2["message"](); // Calls myFunc2()

// Modify array items in-place using & reference; always unset() the reference variable after the loop
foreach($cars as &$carr) {
    $carr = "Ford";
}
unset($carr);
var_dump($cars);

// Append one item using [] or multiple items using array_push()
$fruits = array("Apple", "Banana", "Cherry");
$fruits[] = "Kiwi";
echo "<br>";
var_dump($fruits);
array_push($fruits, "Orange", "Lemon");
echo "<br>";
var_dump($fruits);

// array_splice(array, offset, length, replacement): replaces 1 item at index 1 ("Banana") with "Gauva"
$new_fruit = "Gauva";
array_splice($fruits, 1, 1, $new_fruit);
echo "<br>";
var_dump($fruits);

?>