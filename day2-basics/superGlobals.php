<?php
echo "<br>";

$x = 75;
function myFunc() {
    // $GLOBALS['x'] accesses global variables directly from inside a function
    echo $GLOBALS['x'];
    echo "<br>";

    // global $x imports the global variable into local scope
    global $x;
    echo $x;
    echo "<br>";
}
myFunc();

// $_SERVER holds server and execution environment information
echo $_SERVER['PHP_SELF'];        // Filename of the currently executing script
echo "<br>";
echo $_SERVER['SERVER_NAME'];     // Hostname of the server (e.g. localhost)
echo "<br>";
echo $_SERVER['HTTP_HOST'];       // Host header from the current request
echo "<br>";
// HTTP_REFERER is only set when the user arrives via a link from another page
// echo $_SERVER['HTTP_REFERER'];
echo "<br>";
echo $_SERVER['SCRIPT_FILENAME']; // Absolute path of the currently executing script

?>