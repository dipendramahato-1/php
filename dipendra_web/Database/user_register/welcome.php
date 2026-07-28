<?php

    // session_start();
    // if(isset($_SESSION['username'])){ ?>
    //     <h2> Hi <?= $_SESSION['username']; ?> !!!</h2>
    // <?php } else {
    //     header('location: login.php');
    // }
    
    if(isset($_COOKIE['username'])){ ?>
        <h2> Hi <?= $_COOKIE['username']; ?> !!!</h2>
    <?php } else {
        header('location: login.php');
    }

?>

<a href="logout.php">Logout</a>