<?php
// "w" mode opens for writing and erases existing content (or creates the file if missing)
$myfile = fopen("writingFile.txt", "w") or die("Unable to open file!");
$txt = "Vijay Kumar\n";
fwrite($myfile, $txt);
$txt = "From Bangalore\n";
fwrite($myfile, $txt);
fclose($myfile);

// Opening again with "w" overwrites the previous content ("Vijay Kumar...")
$myfile2 = fopen("writingFile.txt", "w") or die("Unable to open file!");
$txt = "Bhagyashree\n";
fwrite($myfile2, $txt);
fclose($myfile2);

// "a" (append) mode adds new content to the end without erasing existing text
$myfile3 = fopen("writingFile.txt", "a") or die("Unable to open file!");
$txt = "from UP\n";
fwrite($myfile3, $txt);
fclose($myfile3);

?>