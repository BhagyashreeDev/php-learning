<?php
// Trait: reusable group of methods that can be shared across multiple classes (solves single-inheritance limits)
trait message1 {
    public function msg1() {
        echo "PHP OOP is fun!";
    }
}

class Welcome {
    // Include the trait's methods inside Welcome using "use"
    use message1;
}

$obj = new Welcome();
$obj->msg1();

?>