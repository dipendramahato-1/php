<?php
    class Player{
        private $jerseyNo;
        private  $club;
        private  $name;

        public function __construct($n, $jerseyNo, $club)
        {
            $this->name = $n;
            $this->jerseyNo = $jerseyNo;
            $this->club = $club;    
            
            
        }

        public function getName(){
            return $this->name;
        }
        public function getJerseyNo(){
            return $this->jerseyNo;
        }
        public function getClub(){
            return $this->club;
        }



    }

    $player = new Player("ABD", 17, "RCB");
    echo "<br>Player name : ". $player->getName();
    echo "<br>Player Jersey No : ". $player->getJerseyNo();
    echo "<br>Player club : ". $player->getClub();




?>