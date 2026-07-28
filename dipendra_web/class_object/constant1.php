<?php

    class Bank {
        const Bank_Name = "Nabil Bank";
        public function showBankName(){
            echo self::Bank_Name;
        }
    }

    $bank = new Bank();
    $bank->showBankName();
?>