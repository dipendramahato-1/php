<?php
class Player{
    public string $name;

    public function __construct(string $n)
    {
        $this->name = $n;
    }

    public function warmUp()
    {
        echo "$this->name is started warming up!!";
    }
}

class Goalkeeper extends Player {
    public int $saves=0;

    public function __construct(string $n)
    {
        parent::__construct($n);
    }

    public function save()
    {
        $this->saves++;
        echo "$this->name made an excellent save!!!. Total saves: $this->saves<br>";
    }

}

class Striker extends Player
    {
        public int $goals=0;

        public function __construct(string $n)
    {
        parent::__construct($n);
    }

        public function shot(){
            $this->goals++;
            echo "$this->name hit a shot and scored a beautiful goal!!!. Total goals: $this->goals<br>";
        }
    }


    $gk = new Goalkeeper("Emi Martinez");
    $gk->warmUp();
    $gk->save();

    $st = new Striker("Erling Haland");
    $st->warmUp();
    $st->shot();

?>