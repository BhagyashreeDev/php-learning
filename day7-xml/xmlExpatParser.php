<?php
    // Expat is an event-based (streaming) XML parser: fast and low-memory for large files
    // Callback run when an opening tag is encountered (tag names are uppercased by default)
    function start($parser, $element_name, $element_attrs) {
        switch($element_name) {
            case "NOTE":
                echo "--- Note ---<br>";
                break;
            case "TO":
                echo "To: ";
                break;
            case "FROM":
                echo "From: ";
                break;
            case "HEADING":
                echo "Heading: ";
                break;
            case "BODY":
                echo "Message: ";
                break;
        }
    }

    // Callback run when a closing tag is encountered
    function stop($parser, $element_name) {
        echo "<br>";
    }

    // Callback run for text/character data inside elements
    function char($parser, $data) {
        echo $data;
    }

    $stream = fopen("note.xml", "r");
    $parser = xml_parser_create();

    // Register opening/closing tag handlers and character data handler
    xml_set_element_handler($parser, "start", "stop");
    xml_set_character_data_handler($parser, "char");

    // Read and parse the XML file in 4KB chunks until end-of-file (feof)
    while($data = fread($stream, 4096)) {
        xml_parse($parser, $data, feof($stream)) or die(sprintf("XML Error: %s at line %d", xml_error_string(xml_get_error_code($parser)), xml_get_current_line_number($parser)));
    }

    // Free parser memory and close file stream
    xml_parser_free($parser);

    fclose($stream);
?>