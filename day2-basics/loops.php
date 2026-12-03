<?php
// while loop: checks condition before each iteration
$i = 0;
while ($i < 10) {
    // break exits the loop immediately when $i reaches 2 (prints 0 and 1)
    if ($i==2) break;
    echo $i."While-loop <br>";
    $i++;
}

// do...while loop: always runs the body at least once, then checks condition
// $i starts at 2 (left over from the while loop) and runs while $i < 10
do {
    echo $i."Do-While loop <br>";
    $i++;
} while($i<10);

// for loop: (initialize; condition; increment) - best when iteration count is known
for($j=0; $j<5; $j++) {
    echo $j."<br>";
}

?>