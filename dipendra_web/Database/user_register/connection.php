<?php
            
            $host='localhost';
            $username='root';
            $password='';
            $database= 'db_orchid';
            $port = 3307;


            $connection = mysqli_connect($host, $username, $password, $database, $port);
            if(!$connection){
                die("Connection failed");
            } 
           

?>