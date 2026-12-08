<?php
// Read selected artist name from ?q= and load catalog.xml with DOMDocument
$q=$_GET["q"];

$xmlDoc = new DOMDocument();
$xmlDoc->load("catalog.xml");

$x=$xmlDoc->getElementsByTagName('ARTIST');

// Find the <ARTIST> element matching $q and grab its parent <CD> node
for ($i=0; $i<=$x->length-1; $i++) {
  // nodeType == 1 skips whitespace/text nodes and checks only XML element nodes
  if ($x->item($i)->nodeType==1) {
    if ($x->item($i)->childNodes->item(0)->nodeValue == $q) {
      $y=($x->item($i)->parentNode);
    }
  }
}

$cd=($y->childNodes);

// Print each element inside the matched <CD> node
for ($i=0;$i<$cd->length;$i++) {
  //Process only element nodes
  if ($cd->item($i)->nodeType==1) {
    echo("<b>" . $cd->item($i)->nodeName . ":</b> ");
    echo($cd->item($i)->childNodes->item(0)->nodeValue);
    echo("<br>");
  }
}
?>