<?php

    
    // just change w with a to avoid overwite    

    $file = fopen("file.txt", "a");

    // write to the file

    $res = fwrite($file, "I am not trying to overwrite");

    if($res) {
        echo "Content has been written to the file";
    }
    else{
        echo "Failed to write the content to the file";
    }

    fclose($file);
?>