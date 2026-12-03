<?php
// Note: match() was introduced in PHP 8.0 and is NOT supported in PHP 7.4 (use switch instead).
// Key differences from switch: match returns a value, uses strict (===) comparison,
// does not need break, and throws UnhandledMatchError if no branch matches without default.

// $favcolor = "red";
// try {
//     $text = match($favcolor) {
//         "red" => "I am red",
//         "blue" => "I am blue",
//         "green" => "I am green",
//     };
// } catch(\UnhandledMatchError $e) {
//     var_dump($e);
// }

// echo $text;

// Multiple conditions can be comma-separated in a single match arm (PHP 8.0+)
// $d = 3;

// $text = match($d) {
//   1, 2, 3, 4, 5 => "The week feels so long!",
//   6, 0 => "Weekends are best!",
//   default => "Invalid day",
// };

// echo $text;

?>