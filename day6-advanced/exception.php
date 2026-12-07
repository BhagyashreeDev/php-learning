<?php
function divide($x, $y) {
    if($y == 0) {
        // throw stops normal execution and jumps to the matching catch block
        throw new Exception("Cannot divide by zero.");
    }
    return $x / $y;
}

// try runs code that might throw an exception
try {
    echo divide(5, 0);
} catch(Exception $e) {
    // Exception object methods give file, line, numeric code (default 0), and message
    $file = $e->getFile();
    $line = $e->getLine();
    $code = $e->getCode();
    $message = $e->getMessage();
  echo "Exception thrown in $file on line $line: [Code $code] $message";
} finally {
    // finally always runs whether an exception occurred or not
    echo '<br> Process complete.';
}

?>