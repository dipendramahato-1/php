<?php

    // Read id from url - query parameter
    $id = $_GET['uid'];

    //Connection
    /** @var mysqli $connection */
    include "connection.php";

    //Build query to delete student
    $deleteQuery = "DELETE FROM users WHERE Id=$id";

    // Execute the query
    $res = mysqli_query($connection, $deleteQuery);

    if($res){
        //Delete success
        header('location: display_user.php');
    }

?>

