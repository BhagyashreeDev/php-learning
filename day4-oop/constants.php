<?php
    class Goodbye {
        // Class constant: cannot be changed once defined
        const MESSAGE = "Thank you!";

        public function bye() {
            // Inside the class, access constants using self::
            echo self::MESSAGE . "<br>";
        }
    }

    // Outside the class, access constants using ClassName:: without creating an object
    echo Goodbye::MESSAGE;
?>