<?php
class greeting {
    // static methods belong to the class itself and can be called without creating an object
    public static function welcome() {
        echo "Hello World!";
    }

    public function __construct() {
        // Inside the class, call a static method using self::
        self::welcome();
    }
}

// Call static method directly using ClassName::method()
greeting::welcome();
// Creating an object triggers __construct(), which also calls self::welcome()
new greeting();
?>