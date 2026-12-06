<?php
    class Fruit {
        public $name;       // Accessible everywhere (inside class, child classes, and outside)
        protected $color;   // Accessible only inside Fruit and its child classes
        private $price;     // Accessible only inside Fruit itself

        public function get_details() {
            echo "Name: " . $this->name . ".<br>";
            echo "Color: " . $this->color . ".<br>";
            echo "Price: " . $this->price . ".<br>";
        }
    }

    $apple = new Fruit();
    $apple->name = "Apple"; // Works: $name is public
    $apple->get_details();

    // Fatal Error: cannot access protected property $color from outside the class
    $apple->color = "Red";
    $apple->get_details();

    // Fatal Error: cannot access private property $price from outside the class
    $apple->price = 55;
    $apple->get_details();
?>