<?php
// Capture libxml errors internally instead of printing raw PHP warnings
libxml_use_internal_errors(true);
// Intentionally mismatched closing tags (<wronguser>, <wrongemail>) to trigger XML errors
$myXMLData =
"<?xml version='1.0' encoding='UTF-8'?>
<document>
<user>John Doe</wronguser>
<email>john@example.com</wrongemail>
</document>";

$xml = simplexml_load_string($myXMLData);
if($xml === false) {
    echo "Failed loading XML: ";
    // Loop through all collected XML parsing errors
    foreach(libxml_get_errors() as $error) {
        echo "<br>" . $error->message;
    }
} else {
    print_r($xml);
}

?>