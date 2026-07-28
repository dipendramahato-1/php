<?php
class InvalidAgeException extends Exception{

}

function checkAge(int $age){
    if($age<0){
        throw new InvalidAgeException("Age cannot be negative");
    }
    echo "The age is $age";
}

try{
    checkAge(-5);
}

catch(InvalidAgeException $ex){
    echo $ex->getMessage();
}

?>