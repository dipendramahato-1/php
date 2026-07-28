<?php
    abstract class Payment 
    {
        
        abstract public function pay(int $amount);
    }

    class EsewaPayment extends Payment
    {
        public function pay(int $amount)
        {
        
            echo "$amount has been paid through eSewa!!";
        }
    }

    class KhaltiPayment extends Payment
    {
        public function pay(int $amount)
        {
            echo "$amount has been paid through Khalti!!";
        }
    }

    $esewa = new EsewaPayment();
    $esewa->pay(1000);

    $khalti = new KhaltiPayment();
    $khalti->pay(5000);

?>