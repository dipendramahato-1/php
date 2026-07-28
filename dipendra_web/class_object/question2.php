<!-- Create a bank account class with account holder and balance. Use a constructor to initialize
both property. Create deposit method and withdraw method like deposit(amount) & withdraw(amount) 
if the withdrawal amount is greater than amount, then shows an insufficient balance. 
Create a display balance method to display the balance. -->

<?php
 
class BankAccount {
    
    public $accountHolder;
    public $balance;


    public function __construct($accountHolder, $balance) 
    {
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
    }

    public function deposit($amount) {
       
            $this->balance += $amount;
            
            echo "Deposited: $" . $amount . "<br>";
            echo "Amount after deposited is $$this->balance <br>";
        
           
    }


    public function withdraw($amount) {
        if ($amount > $this->balance) {
            echo "Insufficient balance.<br>";
        }
        else {
            $this->balance -= $amount;
            echo "Withdrew amount is: $" . $amount . "<br>";
            echo "Amount after withdrew is $$this->balance";
        }
    }

   
    public function displayBalance() {
        echo "Account Holder: $this->accountHolder <br>";
        echo "Current Balance is: $$this->balance <br>";
    }
}

$account = new BankAccount("Dipendra Mahato", 100000);


$account->displayBalance();


$account->deposit(15000);


$account->withdraw(30000);



?>