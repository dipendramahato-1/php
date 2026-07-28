<?php

//     1. if statement

// Syntax:
//     if(condition){
//         Code to be executed
//     }

    //Example
    $number = 10;
    if($number>0){
        echo "$number is a positive number";
    }
    echo "<br>";


    // 2. if else statement
    //     Syntax:
    //     if(condition){
    //         code to be executed
    //     }
    //     else{
    //         code to be executed
    //     }
    //     example


    $number = -10;
    if($number>0){
        echo "$number is a positive number";
    }
    else{
        echo "$number is a negative number";
    }
    echo "<br>";

    

    // 3. if-else if-else statement
    // Syntax:
    //     if(condtion){
    //         code to be executed;
    //     }
    //     else if(condtion){
    //         code to be executed;
    //     }
    //     else{
    //         code to be executed;
    //     }
    // example: 
    $number = 0;
    if($number>0){
        echo "$number is a positive number";
    }
    else if($number===0){
        echo "$number equals to zero";
    }
    else{
        echo "$number is  a negative number";
    }
    echo "<br>";



?>