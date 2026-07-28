<?php
    class Animal
    {
        public string $name;

        public function __construct(string $n)
        {
            $this->name = $n;
        }

        public function makeSound()
        {
            echo "$this->name is making a sound...<br>";
        }

        public function move()
        {
            echo "$this->name is moving...<br> ";
        }

    }
    class Dog extends Animal {
        public function makeSound() {
            echo "$this->name is barking: woof! woof! <br>";
        }

        public function move()
        {
            echo "4this->name is running on four legs.<br>";   
        
        }
    }


    class Bird extends Animal {
        public function makeSound() {
            echo "$this->name is chirping: Tweet! Tweet!<br>";
        }

        public function move()
        {
            echo "$this->name is flying in the sky. <br>";   
        
        }
    }

    $dog = new Dog("Buddy");
    $dog->makeSound();
    $dog->move();
    echo "<br>";

    $bird = new Bird("Tweety");
    $bird->makeSound();
    $bird->move();

?>