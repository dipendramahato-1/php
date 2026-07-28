<!-- Create a class called "Rectangle" with two properties length and breadth.
Create two methods in the class "calculatorArea()" and "calculatorPerimeter()"
"calculateArea" returns the area of rectangle
"caluclatePerimeter()" returns the perimeter of Rectangle.
Create an object and print the results. --> 

<?php
    class Rectangle {
        public $length = 10;
        public $breadth = 20;

        public function calculateArea() {
            return $this->breadth * $this->length;
        }

        public function calculatePerimeter() {
            return 2 * ($this->breadth + $this->length);
        }
    }

    $rectangle = new Rectangle();
    echo "Area is " . $rectangle->calculateArea() . "<br>";
    echo "Perimeter is " . $rectangle->calculatePerimeter();
?>
