
<?php

    if(isset($_POST['register'])){
        //Read the form values

        $isValid = true;

        if(isset($_POST['name']) && !empty(trim($_POST['name'])))
        {
            
            $namePattern = "/^[a-zA-Z\s]+$/";
            if(preg_match($namePattern, $_POST['name'])){
                
                $fullName = $_POST['name'];     
            }else{
                echo "<p style='color:red'>Name ony contains alphabet</p>";
                $isValid = false;
            } 
        }else{
             echo "<p style = 'color:red;' >Username cannot be empty</p> ";
            $isValid = false;
        }

        if(isset($_POST['email']) && !empty($_POST['email'])){
            $emailPattern = "/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
            if(preg_match($emailPattern, $_POST['email'])){
                $email = $_POST['email'];
                
            } else {
                echo "<p style='color:red'>Email must be in proper format</p>";
                $isValid = false;
            }
        } else {
        
                echo "<p style='color:red'>Email is required</p>";
                $isValid = false; 
        }
        
        if ( isset($_POST['password']) && !empty($_POST['password'])) 
        {
            $passwordPattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{6,}$/"; 
            if(preg_match($passwordPattern, $_POST['password']))
            {
                $studentPassword = $_POST['password'];
            } else 
            {
                echo "<p style='color:red'>Password must be at least 6 characters, include letters and numbers.</p>";
                $isValid = false;
            }
        } 
        else {
            echo "<p style='color:red'>Password is required.</p>";
                
            $isValid = false;
        }


        if ( isset($_POST['confirmPassword']) && !empty($_POST['confirmPassword'])) 
        {
            $passwordPattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/"; 
            if(preg_match($passwordPattern, $_POST['confirmPassword']))
            {
                $confirmPassword = $_POST['confirmPassword'];
            } else 
            {
                echo "<p style='color:red'>Confirm Password must be at least 6 characters, include letters and numbers.</p>";
                $isValid = false;
            }
        } 
        else {
            echo "<p style='color:red'>Confirm Password is required.</p>";
                
            $isValid = false;
        }
        
        if(isset($confirmPassword) && isset($studentPassword) && $confirmPassword != $studentPassword)
        {
            echo "<p style='color:red'>Both Password should be same</p>";
                
            $isValid = false;
        }

        if($isValid)
        {
            // connection to the database

           include "connection.php"; 

            

            $query = "INSERT INTO students(name,email,password) values ('$fullName', '$email', '$studentPassword')";

            $result = mysqli_query($connection, $query);

            if($result) {
                echo "<p style='color:green'>Student registered successfully</p>";
            }else{
                echo "<p style='color:red'>Failed to register</p>";
            }
        }



        
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
</head>
<body>
    <h2>Student Registration</h2>

    <form action="" method="post">
        <!-- <label for="id">Id</label>
        <input type="number" name="id" id="id"/> -->

        <label for="name">Name</label>
        <input type="text" name="name" id="name"/> <br><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email"><br><br>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"><br><br>

        <label for="confirmPassword">Confirm Password</label>
        <input type="password" name="confirmPassword" id="confirmPassword"><br><br>

        <input type="submit" value="Register" name="register"/>


    </form>

</body>
</html>