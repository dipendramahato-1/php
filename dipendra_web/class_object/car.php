<?php
    class Car {
        public $name = "BYD";
        public $model = "Atto 3";
        public $amount = "$400000";

        public function getName(){
            return $this->name;
        }
        public function getModel(){
            return $this->model;
        }
        public function getAmount(){
            return $this->amount;
        }

    }

    $car = new Car();
    echo "Name of car: ".$car->getName();
    echo "<br>Model of car: ".$car->getModel();
    echo "<br>Name of car: ".$car->getAmount();

?>

