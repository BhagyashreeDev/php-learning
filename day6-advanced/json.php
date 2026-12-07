<?php
// json_encode() converts an associative array into a JSON object: {"Peter":35,...}
$age = array("Peter"=>35, "Ben"=>37, "Joe"=>43);
echo json_encode($age);

echo "<br><br>";

// json_encode() converts an indexed array into a JSON array: ["Volvo","BMW","Toyota"]
$cars = array("Volvo", "BMW", "Toyota");
echo json_encode($cars);

echo "<br><br>";

$jsonobj = '{"Peter":35, "Ben":37, "Joe":43}';
// json_decode() returns a PHP stdClass object by default
var_dump(json_decode($jsonobj));
echo "<br><br>";
// Passing true as the 2nd argument returns an associative array instead
var_dump(json_decode($jsonobj, true));

echo "<br>";
// Access object properties with ->
$obj = json_decode($jsonobj);
echo $obj->Peter;
echo "<br>";
echo $obj->Ben;

echo "<br>";
// Access associative array elements with ["key"]
$arr = json_decode($jsonobj, true);
echo $arr["Peter"];
echo "<br>";
echo $arr["Ben"];

echo "<br><br>";
// foreach can loop through JSON-decoded object properties or array keys
foreach($obj as $key=>$value) {
    echo $key . "=>" . $value . "<br>";
}
?>