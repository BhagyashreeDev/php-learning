<?php
// Y = 4-digit year, m = month (01-12), d = day (01-31)
echo "Today is ".date("Y/m/d")."<br>";

// l = full day name (e.g. Friday)
echo "Today is ".date("l")."<br>";

// F = full month name, j = day without leading zero
echo date("l, F j, Y")."<br>";

// H = 24-hour format (00-23), i = minutes, s = seconds
echo "The time is ".date("H:i:s")."<br>";
// h = 12-hour format (01-12), a = am/pm
echo "The time is ".date("h:i:s a")."<br>";

?>