<!-- Create an abstract class Shape with the abstract method calculateArea.
Implement the method of Shape Class in:
    -Rectangle class
    -Square class
Claculate the area of Rectangle and Square  -->


<?php

abstract class Shape {
    
    abstract public function calculateArea();
}

class Rectangle extends Shape {
    private $length;
    private $breadth;

    
    public function __construct($length, $breadth) {
        $this->length = $length;
        $this->breadth = $breadth;
    }

    public function calculateArea() {
        return $this->length * $this->breadth;
    }
}


class Square extends Shape {
    private $side;

    
    public function __construct($side) {
        $this->side = $side;
    }

    
    public function calculateArea() {
        return $this->side * $this->side;
    }
}


$rectangle = new Rectangle(10, 20);
$square = new Square(15);


echo "Area of Rectangle: " . $rectangle->calculateArea() . "<br>";
echo "Area of Square: " . $square->calculateArea();
?>
