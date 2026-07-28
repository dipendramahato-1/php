<?php
class Animal {
    public string $name;
    public string $color;

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function eat() 
    {
        echo $this->name." is eating. <br>";
    }
}

class Dog extends Animal 
{
    public function bark()
    {
        echo $this->name . " is barking: Woof! Woof!<br>";
    }
}

class Cat extends Animal
{
    public function meow()
    {
        echo $this->name . " is meowing: Meow! Meow! <br>";
    }
}

$dog = new Dog();
$dog->setName("Buddy");
$dog->eat();
$dog->bark();


$cat = new Cat();
$cat->setName("Biralo");
$cat->eat();
$cat->meow();





?>