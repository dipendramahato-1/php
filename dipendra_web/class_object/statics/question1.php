<?php
class Visitor{
    public static int $noOfVisitors=0;

    public static function addVisitors(){
        self::$noOfVisitors++;
    }
}

Visitor::addVisitors();  //0
Visitor::addVisitors();   //1
Visitor::addVisitors();   //2    

echo "Total number of visitors: ".Visitor::$noOfVisitors;   //3

?>