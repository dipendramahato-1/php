<?php
    class Player{
        public $name;
        public $jerseyNo;
        public $club;

        public function __construct($n, $jerseyNo, $club)
        {
            $this->name = $n;
            $this->jerseryNo = $jerseyNo;
            $this->club = $club;    
            
            
        }

        public function __destruct()
        {
            echo "<br>Destructor has been called";
        }
    }

    $player = new Player("ABD", 17, "RCB");
    echo "<br>Player name : $player->name";
    echo "<br>Player Jersey No: $player->jerseyNo";
    echo "<br>Player club : $player->club";




?>