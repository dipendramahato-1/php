<?php
            
            $host='localhost';
            $username='root';
            $password='';
            $database= 'web_tech';
            $port = 3307;


            $connection = mysqli_connect($host, $username, $password, $database, $port);
            if(!$connection){
                die("Connection failed");
            } 
           

?>