<?php

    //  open the file
    $file = fopen('file.txt', 'r');

    // Get the size of file in byte
    $size = filesize('file.txt');

    // Read the content of the file
    $content = fread($file, $size);

    // print result
    echo $content;
    echo "<br> $size";

    // close teh file 

    fclose($file); 
?>