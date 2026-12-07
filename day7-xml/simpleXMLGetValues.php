<?php
$xml = simplexml_load_file("note.xml") or die("Error: Cannot create object");

// Access single XML child elements directly as object properties
echo $xml->to . "<br>";
echo $xml->from . "<br>";
echo $xml->heading . "<br>";
echo $xml->body;

echo "<br><br>";

$bookXml = simplexml_load_file("books.xml") or die("Error: Cannot create object");
print_r($bookXml);
echo "<br>";

// Access repeated <book> elements by 0-based index
echo $bookXml->book[0]->title . "<br>";
echo $bookXml->book[1]->title. "<br>";

echo "<br><br>";

// children() loops over all child elements (<book>) under the root
foreach($bookXml->children() as $books) {
    echo $books->title . ", ";
    echo $books->author . ", ";
    echo $books->year . ", ";
    echo $books->price . "<br>";
}

echo "<br><br>";

// Access XML attributes using array-style ['attributeName'] syntax
echo $bookXml->book[0]['category'] . "<br>";
echo $bookXml->book[1]->title['lang'];

echo "<br><br>";

foreach($bookXml->children() as $books) {
    echo $books->title['lang'];
    echo "<br>";
}
?>