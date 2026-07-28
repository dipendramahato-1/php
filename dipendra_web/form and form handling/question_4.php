<!-- Solving question number 3 by myself -->

<?php
$errors = [];
if (isset($_POST['login'])) 
{
        $isValid = true;


    // if (!empty(trim($_POST['username']))) 
    // {
    //     echo "Name: " . $_POST['username'] . "<br>";
    // } else {
    //     echo " Username is required<br>";
    //     $isValid = false;
    // }

    if(
        isset($_POST['username']) &&
        !empty($_POST['username']) &&
        trim($_POST['username']) !== ""
    ){
        $namePattern = "/^[a-zA-Z]+$/";
        if(preg_match($namePattern, $_POST['username'])){
            echo "Name: " . $_POST['username'];
        }else{
            $errors['nameError'] = "Username should only include character.";
        }

        
    }
    else{
            $errors['nameError'] = "Username is required";
            $isValid = false;
            
        }

    
    if (!empty($_POST['age']) && $_POST['age'] > 0) 
    {
        echo "Age: " . $_POST['age'] . "<br>";
    } else {
        echo " Age must be a positive number<br>";
        $isValid = false;
    }

    
    if (!empty($_POST['password'])) 
    {
        echo "Password: " . $_POST['password'] . "<br>";
    } else {
        echo "Password is required<br>";
        $isValid = false;
    }

    
    if (!empty($_POST['gender'])) 
    {
        echo "Gender: " . $_POST['gender'] . "<br>";
    } else {
        echo " Please select a gender<br>";
        $isValid = false;
    }

    
    if (!empty($_POST['hobbies'])) 
    {
        echo "Hobbies: ";
        foreach ($_POST['hobbies'] as $hobby) {
            echo $hobby . " ";
        }
        echo "<br>";
    } else {
        echo " Please select at least one hobby<br>";
        $isValid = false;
    }

    
    if (!empty($_POST['faculty'])) 
    {
        echo "Faculty: " . $_POST['faculty'] . "<br>";
    } else {
        echo " Please select a faculty<br>";
        $isValid = false;
    }

    
    if (!empty(trim($_POST['note']))) 
    {
        echo "Note: " . $_POST['note'] . "<br>";
    } else {
        echo " Note cannot be empty<br>";
        $isValid = false;
    }


    if ($isValid) {
        echo "<br>All inputs are valid!";
    } else {
        echo "<br>Please correct the errors above.";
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
           <h2>Student Registration</h2>
        <label for="username">Username</label>
        <input type="text" id="username" name="username">
        <?php 
            if(isset($errors['nameError'])) { ?>
            <span style = "color:red; "> <?php echo $errors['nameError']; ?> </span>

          <?php  }
        ?>



      
       
        <br><br>
        <label for="age">Age</label>
        <input type="number" name="age" id="age">
        <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <br><br>

        <label for="gender">Gender</label>
        <input type="radio" name="gender" value="male" id="male">
        <label for="male">Male</label>
        <input type="radio" name="gender" value="female" id="female">
        <label for="female">Female</label>
        <br><br>

        <label for="hobbies">Hobbies</label>
        <input type="checkbox" name="hobbies[]" value="cricket" id="cricket">
        <label for="cricket">Cricket</label>
        <input type="checkbox" name="hobbies[]" value="football" id="football">
        <label for="football">Football</label>
        <br><br>

        <label for="faculty">Faculty</label>
        <select name="faculty" id="faculty">
            <option value="">Select Option</option>
            <option value="BIM">BIM</option>
            <option value="BCA">BCA</option>
            <option value="CSIT">CSIT</option>
            <option value="BBA">BBA</option>
        </select>
        <br><br>

        <label for="note">Note</label>
        <textarea name="note" id="note"></textarea>


        <br><br>
        
        <input type="submit" value="Login" name="login">
    </form>



</body>
</html>