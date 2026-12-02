<?php
// var_dump() prints both the data type and value of a variable

// Integer: whole number without decimals
$x = 6;
var_dump($x);

// String: sequence of characters inside quotes
$name = "Bhagya";
var_dump($name);

// Float (double): number with a decimal point
$y = 10.89;
var_dump($y);

// Boolean: true or false
$z = true;
var_dump($z);

// Array: stores multiple values (can mix types) in one variable
$cars = array("Volvo", "BMW", "Toyota", 90);
var_dump($cars);

// Object: an instance of a class (blueprint with properties and methods)
class Flower {
    public $color;
    public $petals;

    // __construct (double underscore) runs automatically when "new Flower(...)" is called
    public function __construct($color, $petals) {
        $this->color = $color;
        $this->petals = $petals;
    }

    public function message() {
        return "My Flower is a " . $this->color . " " . $this->petals . "!";
    }
}

$myFlower = new Flower("White", 5);
var_dump($myFlower);

// NULL: represents a variable with no value
$a = "Hi";
$a = null;
var_dump($a);

?>