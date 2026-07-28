<?php
    class Person {
        public $name = "Dipendra Mahato";
        public $age = 20;
        public $gender = "Male";

        public function displayPersonInfo()
        {
            echo "Name: $this->name";
            echo "Age: $this->age";
            echo "Gender: $this->gender";
        }
    }

    $person = new Person();
    $person->displayPersonInfo();

?>