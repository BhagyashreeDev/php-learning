<?php
   // DOMDocument is a tree-based parser that loads the entire XML into memory
   $xmlDoc = new DOMDocument();
   $xmlDoc->load("note.xml");
   // saveXML() dumps the DOM tree back out as an XML string
   print $xmlDoc->saveXML(); 

   echo "<br><br>";

   // documentElement is the root element (<note>)
   $x = $xmlDoc->documentElement;

   // childNodes includes both element nodes and whitespace #text nodes
   foreach($x->childNodes AS $item) {
    print $item->nodeName . " = " . $item->nodeValue . "<br>";
   }
?>