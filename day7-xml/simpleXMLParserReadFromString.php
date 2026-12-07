<?php
// SimpleXML converts an XML string into an easy-to-read object
$myXMLData = 
"<?xml version='1.0' encoding='UTF-8'?>
<note>
<to>Tove</to>
<from>Jani</from>
<heading>Reminder</heading>
<body>Don't forget me this weekend!</body>
</note>";

// simplexml_load_string() parses XML from a string (returns false on error)
$xml = simplexml_load_string($myXMLData) or die("Error: Cannot create object");

print_r($xml);

?>