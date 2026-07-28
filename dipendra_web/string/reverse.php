<!-- WAP to reverse a string
input = Hello
output = olleH -->

<?php
    $name = "Hello Dipendra";
    $total = strlen($name);
    $rev = '';
    for($i=$total-1;$i>=0;$i--){
        $rev .= $name[$i];
       
    }

    echo $rev;


?>


<!-- or you can use strlen -->