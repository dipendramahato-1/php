<?php
interface Flyable {
    public function fly();
}

interface Swimmable {
    public function swim();
}

class Duck implements Flyable, Swimmable 
{
    public function fly()
    {
        echo "Duck is flying.<br>";
    }

    public function swim()
    {
        echo "Duck is swimming.<br>";
    }
}

$duck = new Duck();
$duck->fly();
$duck->swim();

?>