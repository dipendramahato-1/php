<?php

    $file = fopen('file.txt', 'r');

    // feof() = check if end of file has been reached
    // fgets() = read teh file one line at a time
    while(!feof($file)){
        echo fgets($file) . "<br>";
    }

    fclose($file);

?>