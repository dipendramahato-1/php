<?php

    $file = fopen("file.txt", "w");

    // write to the file

    $res = fwrite($file, "Hello Dipendra \n How are you?");

    if($res) {
        echo "Content has been written to the file";
    }
    else{
        echo "Failed to write the content to the file";
    }

    fclose($file);
?>