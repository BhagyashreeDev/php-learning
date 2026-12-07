<?php
// Validate integer within a specific min/max range using the "options" array
$int = 122;
$min = 1;
$max = 200;

if(filter_var($int, FILTER_VALIDATE_INT, array(
    "options" => array("min_range"=>$min, "max_range"=>$max)
)) === false) {
    echo("Variable value is not within the legal range");
} else {
    echo("Variable value is within the legal range");
}

echo "<br><br>";

// FILTER_FLAG_IPV6 restricts validation strictly to IPv6 addresses
$ip = "2001:0db8:85a3:08d3:1319:8a2e:0370:7334";
if(filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false) {
    echo("$ip is a valid IPv6 address");
} else {
  echo("$ip is not a valid IPv6 address");
}

echo "<br><br>";

// FILTER_FLAG_QUERY_REQUIRED passes only if the URL has a query string (?...)
$url = "https://www.w3schools.com?bchdbc";
if(filter_var($url, FILTER_VALIDATE_URL, FILTER_FLAG_QUERY_REQUIRED) !== false) {
    echo("$url is a valid URL with a query string");
} else {
    echo("$url is not a valid URL with a query string");
}

echo "<br><br>";

$str = "<h1>Hello WorldÆØÅ!</h1>";

// FILTER_SANITIZE_SPECIAL_CHARS escapes HTML tags; FILTER_FLAG_STRIP_HIGH strips characters with ASCII > 127
$newstr = filter_var($str, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_FLAG_STRIP_HIGH);
echo $newstr;

?>