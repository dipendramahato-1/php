<!-- Create a form with Employee name, basic salary and years of services.
-validate all inputs. 
-calculate :   
    Bonus: 20% if service > 5 years, otherwise 10% 
    Tax: 5% if salary exceeds a threshold(for eg: 200000)
    Display the final salary: 

     -->


<?php
    
    $name = "";
    $salary = 0;
    $service = 0;
    $errors = [];

    if(isset($_POST['calculate']))
    {
        $isValid = true;

        //name validation
        if(
            isset($_POST['name']) &&
            !empty($_POST['name']) &&
            trim($_POST['name']) !== ""
        ) { 
                $namePattern = "/^[a-zA-Z\s]+$/";
                if(preg_match($namePattern, $_POST['name']))
                {
                    $name = $_POST['name'];
                }else
                {
                    $errors['nameError'] = "Username should only include characters.";
                    $isValid = false;
                }
          }

        else{
             $errors['nameError'] = "Username is required";
            $isValid = false;
    
        }

        // salary validation
        if(isset($_POST['salary']) && is_numeric($_POST['salary'])  )
        {
            
            if($_POST['salary'] >  0)
            {
                $salary = $_POST['salary'];
            }
            else
            {
                $errors['salaryError'] = 'Salary amount must be greater than 0';
            }

        }
        else{
            $errors['salaryError'] = "Salary amount is required in number";
            $isValid = false;
        }

        // service validation
         if(isset($_POST['service']) && is_numeric($_POST['service'])  )
        {
            
            if($_POST['service'] >  0)
            {
                $service = $_POST['service'];
            }
            else
            {
                $errors['serviceError'] = 'Service should be atleast 1 year';
            }

        }
        else{
            $errors['serviceError'] = "Service is required in year";
            $isValid = false;
        }

        if($isValid)
        {
            $bonusRate = ($service > 5) ? 0.2  : 0.1 ;
            $bonusAmount = $bonusRate * $salary;
            
            $taxAmount = ($salary > 200000) ? $salary * 0.05 : 0;

            $finalAmount = $salary + $bonusAmount - $taxAmount;

            echo "Name: $name <br>";
            echo "Salary: $salary <br>";
            echo "Years of Service: $service <br>";
            echo "Bonus Amount: $bonusAmount<br>";
            echo "Tax Amount : $taxAmount <br>";
            echo "Final Salay: $finalAmount<br><br>";
        }

    }



    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name">
        <?php if(isset($errors['nameError']) && !empty($errors['nameError'])) { ?>
            <span style="color:red;"><?php echo $errors['nameError']; ?></span>
        <?php } ?>
         <br><br>

        <label for="salary">Salary</label>
        <input type="number" id="salary" name="salary">
        <?php if(isset($errors['salaryError']) && !empty($errors['salaryError'])) { ?>
            <span style="color:red;"> <?php echo $errors['salaryError']; ?> </span>
        <?php } ?>
        <br><br>

        <label for="service">Service</label>
        <input type="number" id="service" name="service">
        <?php if(isset($errors['serviceError']) && !empty($errors['serviceError'])) { ?>
            <span style="color:red;"> <?php echo $errors['serviceError'] ?> </span>

        <?php } ?>
        <br><br>

        <input type="submit" value="Calculate" name="calculate">
    </form>
</body>
</html>