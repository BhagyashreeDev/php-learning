<?php
// Sanitize removes illegal characters; Validate checks if the format is valid (returns false on failure)
$email = "jo@hndoeex.amplecom";

// Remove illegal email characters first, then validate format
$email = filter_var($email, FILTER_SANITIZE_EMAIL);

// Use !== false so valid falsy values (like 0 for ints) are not treated as failed
if(filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
    echo ("$email is a valid email address");
} else {
    echo ("$email is not a valid email address");
}
echo "<br><br>";

$url = "ht://wwww3schools.com";
$url = filter_var($url, FILTER_SANITIZE_URL);

if(filter_var($url, FILTER_VALIDATE_URL) !== false) {
    echo ("$url is a valid URL");
} else {
    echo ("$url is not a valid URL");
}
echo "<br><br>";

// 100.999 is a float, so FILTER_VALIDATE_INT returns false
$int = 100.999;
if(filter_var($int, FILTER_VALIDATE_INT) !== false) {
    echo("Integer is valid");
} else {
    echo ("Integer is not valid");
}
echo "<br><br>";

// Invalid IP (each segment must be 0-255)
$ip = "1278888.0.0.1";
if(filter_var($ip, FILTER_VALIDATE_IP) !== false) {
    echo ("$ip is a valid IP address");
} else {
    echo ("$ip is not a valid IP address");
}

?>