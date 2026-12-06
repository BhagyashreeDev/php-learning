<?php
    class Fruit {
        public $name;
        public $color;

        // __construct() runs automatically when "new Fruit(...)" is called
        function __construct($name, $color) {
            $this->name = $name;
            $this->color = $color;
        }

        // __destruct() runs automatically when the object is destroyed or the script ends
        function __destruct() {
            echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
        }

        function set_details($name, $color) {
            $this->name = $name;
            $this->color = $color;
        }

        function get_details() {
            echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
        }
    }

    // $apple = new Fruit();
    // $apple->set_details("Apple", "Red");
    // $apple->get_details();

    // $banana = new Fruit();
    // $banana->set_details("Banana", "Yellow");
    // $banana->get_details();

    // instanceof checks whether an object belongs to a specific class
    // var_dump($apple instanceof Fruit);
    // echo "<br>";

    // Prints once from get_details(), and once more from __destruct() when the script finishes
    $kiwi = new Fruit("Kiwi", "Green");
    $kiwi->get_details();
?>