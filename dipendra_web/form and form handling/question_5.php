<?php
$errors = [];
if (isset($_POST['login'])) 
{
    $isValid = true;

    
    if(
        isset($_POST['username']) &&
        !empty($_POST['username']) &&
        trim($_POST['username']) !== ""
    ){
        $namePattern = "/^[a-zA-Z]+$/";
        if(preg_match($namePattern, $_POST['username'])){
            echo "Name: " . $_POST['username'] . "<br>";
        }else{
            $errors['nameError'] = "Username should only include characters.";
            $isValid = false;
        }
    }
    else{
        $errors['nameError'] = "Username is required";
        $isValid = false;
    }

    
    if(!empty($_POST['email'])){
        $emailPattern = "/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        if(preg_match($emailPattern, $_POST['email'])){
            echo "Email: " . $_POST['email'] . "<br>";
        } else {
            $errors['emailError'] = "Invalid email format";
            $isValid = false;
        }
    } else {
        $errors['emailError'] = "Email is required";
        $isValid = false;
    }

    
    if (!empty($_POST['age']) && preg_match("/^[1-9][0-9]*$/", $_POST['age'])) {
        echo "Age: " . $_POST['age'] . "<br>";
    } else {
        $errors['ageError'] = "Age must be a positive number";
        $isValid = false;
    }

    
    if (!empty($_POST['password'])) {
        $passwordPattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/"; 
        if(preg_match($passwordPattern, $_POST['password'])){
            echo "Password: " . $_POST['password'] . "<br>";
        } else {
            $errors['passwordError'] = "Password must be at least 6 characters, include letters and numbers.";
            $isValid = false;
        }
    } else {
        $errors['passwordError'] = "Password is required";
        $isValid = false;
    }

    
    if (!empty($_POST['gender'])) {
        echo "Gender: " . $_POST['gender'] . "<br>";
    } else {
        $errors['genderError'] = "Please select a gender";
        $isValid = false;
    }

    
    if (!empty($_POST['hobbies'])) {
        echo "Hobbies: ";
        foreach ($_POST['hobbies'] as $hobby) {
            echo $hobby . " ";
        }
        echo "<br>";
    } else {
        $errors['hobbiesError'] = "Please select at least one hobby";
        $isValid = false;
    }

    
    if (!empty($_POST['faculty'])) {
        echo "Faculty: " . $_POST['faculty'] . "<br>";
    } else {
        $errors['facultyError'] = "Please select a faculty";
        $isValid = false;
    }

    // Note validation
    if (!empty(trim($_POST['note']))) {
        echo "Note: " . $_POST['note'] . "<br>";
    } else {
        $errors['noteError'] = "Note cannot be empty";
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
        <?php if(isset($errors['nameError'])) { ?>
            <span style="color:red;"><?php echo $errors['nameError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="email">Email</label>
        <input type="text" id="email" name="email">
        <?php if(isset($errors['emailError'])) { ?>
            <span style="color:red;"><?php echo $errors['emailError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="age">Age</label>
        <input type="number" name="age" id="age">
        <?php if(isset($errors['ageError'])) { ?>
            <span style="color:red;"><?php echo $errors['ageError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <?php if(isset($errors['passwordError'])) { ?>
            <span style="color:red;"><?php echo $errors['passwordError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="gender">Gender</label>
        <input type="radio" name="gender" value="male" id="male">
        <label for="male">Male</label>
        <input type="radio" name="gender" value="female" id="female">
        <label for="female">Female</label>
        <?php if(isset($errors['genderError'])) { ?>
            <span style="color:red;"><?php echo $errors['genderError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="hobbies">Hobbies</label>
        <input type="checkbox" name="hobbies[]" value="cricket" id="cricket">
        <label for="cricket">Cricket</label>
        <input type="checkbox" name="hobbies[]" value="football" id="football">
        <label for="football">Football</label>
        <?php if(isset($errors['hobbiesError'])) { ?>
            <span style="color:red;"><?php echo $errors['hobbiesError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="faculty">Faculty</label>
        <select name="faculty" id="faculty">
            <option value="">Select Option</option>
            <option value="BIM">BIM</option>
            <option value="BCA">BCA</option>
            <option value="CSIT">CSIT</option>
            <option value="BBA">BBA</option>
        </select>
        <?php if(isset($errors['facultyError'])) { ?>
            <span style="color:red;"><?php echo $errors['facultyError']; ?></span>
        <?php } ?>
        <br><br>

        <label for="note">Note</label>
        <textarea name="note" id="note"></textarea>
        <?php if(isset($errors['noteError'])) { ?>
            <span style="color:red;"><?php echo $errors['noteError']; ?></span>
        <?php } ?>
        <br><br>

        <input type="submit" value="Login" name="login">
    </form>
</body>
</html>
