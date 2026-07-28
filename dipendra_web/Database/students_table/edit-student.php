<?php 
    /** @varchar mysqli $connection */
    include "connection.php";

    $id = $_GET['sid'];
    $sql = "SELECT * FROM students where id=$id";

    $res = mysqli_query($connection, $sql);
    $student = mysqli_fetch_assoc($res);

    if(isset($_POST['update']))
    {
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

        

        if($isValid)
        {
            $query = "UPDATE students SET name ='$fullName', email='$email', password='$studentPassword' WHERE id=$id  ";
            $result = mysqli_query($connection, $query);
            if($result)
            {
                echo "Student updated successfully";
            }
            else{
                echo "Failed to update";
            }
        }
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
</head>
<body>
    <h2>Update Student Info</h2>

    <form action="" method="post">
        <!-- <label for="id">Id</label>
        <input type="number" name="id" id="id"/> -->

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value ="<?= $student['name']?>"/> <br><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value ="<?= $student['email']?>"><br><br>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"  value ="<?= $student['password']?>" ><br><br>


        <input type="submit" value="update" name="update"/>


    </form>

</body>
</html>