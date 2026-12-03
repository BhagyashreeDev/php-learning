<?php
// sort() sorts indexed arrays in ascending order (alphabetical or numerical)
$cars = array("Volvo", "BMW", "Toyota");
sort($cars);
print_r($cars);

echo "<br>";

$numbers = array(4, 6, 2, 22, 11);
sort($numbers);
print_r($numbers);

echo "<br>";

// rsort() sorts indexed arrays in descending order
rsort($numbers);
print_r($numbers);

echo "<br>";

// asort() sorts associative arrays in ascending order by VALUE (keeps keys)
$age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
asort($age);
print_r($age);

echo "<br>";

// arsort() sorts associative arrays in descending order by VALUE (keeps keys)
$age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
arsort($age);
print_r($age);

echo "<br>";

// ksort() sorts associative arrays in ascending order by KEY
$age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
ksort($age);
print_r($age);

echo "<br>";

// krsort() sorts associative arrays in descending order by KEY
$age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");
krsort($age);
print_r($age);
?>