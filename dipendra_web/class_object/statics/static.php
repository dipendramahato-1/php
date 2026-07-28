<?php
class Bank 
{
    public static string $bankName="Standard Chartered Bank";
    public static function showBankBalance()
    {
        echo "Bank name is: ".self::$bankName;
        echo "<br>";
        echo "Bank name is: ".Bank::$bankName;
    }

}

Bank::showBankBalance();

?>