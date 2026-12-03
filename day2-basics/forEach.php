<?php
// Indexed array: foreach loops through each value in order
$colors = array("red", "green", "blue", "yellow");
foreach($colors as $value) {
    echo "$value <br>";
}

// Associative array: foreach gives both the key and its value
$members = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
foreach($members as $key => $value) {
    echo "$key : $value <br>";
}

// Class with public properties
class Car {
    public $color;
    public $model;

    public function __construct($color, $model) {
        $this->color = $color;
        $this->model = $model;
    }
}

// Object: foreach iterates over all accessible (public) properties as propertyName => value
$myCar = new Car("red", "Volvo");
foreach ($myCar as $x => $y) {
    echo "$x : $y <br>";
}

?>