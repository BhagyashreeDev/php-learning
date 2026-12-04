<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .menu {
            background-color: "pink";
        }
    </style>
</head>
<body>
    <h1>Welcome to my home page!</h1>
    <p>Blaahhhhhh</p>
    <?php include 'footer.php'?>

    <br>
    <br>

    <div class="menu">
        <?php include "menu.php"; 
        // Variables ($color, $car) defined in menu.php are available here after include
        echo "<br>";
        echo "I have a $color $car.";
        ?>
    </div>

        <div class="menu">
        <?php
        // require vs include: meenu.php does not exist, so require triggers a Fatal Error and stops the script
        // (include would only show a Warning and continue)
        require "meenu.php"; 
        echo "<br>";
        echo "I have a $color $car.";
        ?>
    </div>

    <br> <br>
    <?php 
    ?>
</body>
</html>