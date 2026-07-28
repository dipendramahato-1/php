<!-- Create an abstract class Product with a variable price and method getDiscountPrice().
Create classes:
-Electronics 
-Clothing 
-Book 
Provide the different discount rate for each items 
For eg Electronics -10% 
Clothing-20%
Book-20%

And print the discount price -->


<?php

abstract class Product {
    protected $price;

    
    public function __construct($price) {
        $this->price = $price;
    }

    
    abstract public function getDiscountPrice();
}


class Electronics extends Product {
    public function getDiscountPrice() {
        return $this->price - ($this->price * 0.10);
    }
}


class Clothing extends Product {
    public function getDiscountPrice() {
        return $this->price - ($this->price * 0.20);
    }
}


class Book extends Product {
    public function getDiscountPrice() {
        return $this->price - ($this->price * 0.20);
    }
}


$tv = new Electronics(50000);
$shirt = new Clothing(2000);
$novel = new Book(800);


echo "Discounted price of Electronics (TV): " . $tv->getDiscountPrice() . "<br>";
echo "Discounted price of Clothing (Shirt): " . $shirt->getDiscountPrice() . "<br>";
echo "Discounted price of Book (Novel): " . $novel->getDiscountPrice();
?>
