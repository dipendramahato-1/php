<?php
    class Employee{
        public string $name;
        private string $password;
        protected float $salary;

        public function __construct(string $name, string $password, float $salary)
        {
            $this->name = $name;
            $this->password = $password;
            $this->salary = $salary;
        }

        public function getPassword(){
            return $this->password;
        }

    }

    class Manager extends Employee {
        public function getSalary(){
            return $this->salary;
        }
    }

    $manager= new Manager("Dipendra", "gsga4543443", 6345352523);
    echo "Name: $manager->name";
    echo "<br>Password: ". $manager->getPassword();
    echo "<br>Salary: ". $manager->getSalary();
?>