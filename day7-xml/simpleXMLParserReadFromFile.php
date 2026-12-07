<?php
// simplexml_load_file() reads and parses an external .xml file into a SimpleXMLElement object
$xml = simplexml_load_file("note.xml") or die("Error: Cannot create object");
print_r($xml);
?>