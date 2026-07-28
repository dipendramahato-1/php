<!-- Create an interface Payment with a method pay($amount). Implement it in;
EsewaPayment
KhaltiPayment
CashPayment
Each class should display how the payment was made and the amount paid -->

<?php

interface Payment 
{
    public function pay($amount);
}

class EsewaPayment implements Payment 
{
    public function pay($amount) 
    {
        echo "Paid NPR $amount using eSewa.<br>";
    }
}


class KhaltiPayment implements Payment 
{
    public function pay($amount) 
    {
        echo "Paid NPR $amount using Khalti.<br>";
    }
}


class CashPayment implements Payment 
{
    public function pay($amount) 
    {
        echo "Paid NPR $amount in Cash.<br>";
    }
}


$esewa = new EsewaPayment();
$esewa->pay(1500);

$khalti = new KhaltiPayment();
$khalti->pay(2000);

$cash = new CashPayment();
$cash->pay(500);
?>
