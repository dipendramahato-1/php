<?php
    // defining associative array
    $students = [
        "name" => "Dipendra Mahato",
        "age" => 22,
        "address" => "DIllibazzar"
    ];
    
    echo "<pre>";
    print_r($students);

    //Indexed array
    $student2 = [
        "Dipendra Mahato",
        25,
        "Dillibazzar",
    ];
    echo "<pre>";
    print_r($student2);
    echo "<br>";

    echo $students["name"];

?>