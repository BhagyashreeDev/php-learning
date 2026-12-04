<?php
// readfile() reads a file and writes it directly to the output buffer
// echo readfile("webdictionary.txt");

// fopen("file", "r") opens a file in read-only mode
$myfile = fopen("webdictionary.txt", "r") or die("Error: Unable to open file!");
// fread() reads up to the specified number of bytes
// echo fread($myfile, filesize("webdictionary.txt"));

// fgets() reads a single line from the file
// echo fgets($myfile);

// feof() checks if the end-of-file has been reached
// while(!feof($myfile)) {
//     echo fgets($myfile)."<br>";
// }

// fgetc() reads a single character at a time until end-of-file
while(!feof($myfile)) {
    echo fgetc($myfile);
}

// Always close an open file handle with fclose()
fclose($myfile);
?>