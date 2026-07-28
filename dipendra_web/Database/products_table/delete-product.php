<?php

    // Read id from url - query parameter
    $id = $_GET['id'];

    //Connection
    /** @var mysqli $connection */
    include "connection.php";

    //Build query to delete student
    $deleteQuery = "DELETE FROM products WHERE Id=$id";

    // Execute the query
    $res = mysqli_query($connection, $deleteQuery);

    if($res){
        //Delete success
        header('location: display_product.php');
    }

?>