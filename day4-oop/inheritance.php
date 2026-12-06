<?php
    // Parent (base) class
    class Fruit {
        public $name;
        public $color;

        public function __construct($name, $color) {
            $this->name = $name;
            $this->color = $color;
        }

        // protected allows access in Fruit and child classes like Strawberry
        protected function intro() {
            echo "<br> The fruit is $this->name and the color is $this->color.<br>";
        }
    }

    // Child class inherits properties/methods from Fruit using "extends"
    class Strawberry extends Fruit {

        public $weight;

        // Overrides parent __construct() to also accept $weight
        public function __construct($name, $color, $weight) {
            $this->name = $name;
            $this->color = $color;
            $this->weight = $weight;
        }

        // Overrides parent intro() and widens visibility from protected to public
        public function intro() {
    echo "A $this->name is $this->color, and the weight is $this->weight gram.";
  }

        public function message() {
            echo "Am I a fruit or a berry? ";
            $this->intro();
        }
    }

    $strawberry = new Strawberry("Strawberry" , "red", 50);
    $strawberry->message();

    $strawberry->intro();


?>