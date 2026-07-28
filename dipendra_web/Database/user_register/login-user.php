<?php

// start session
session_start();
if(isset($_SESSION['username'])){
    header('location:welcome.php');
}

if(isset($_POST['login'])){
    // Read the form values
    $isValid = true;

    // Email validation
    if(isset($_POST['email']) && !empty($_POST['email'])){
        $emailPattern = "/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        if(preg_match($emailPattern, $_POST['email'])){
            $userEmail = $_POST['email'];
        } else {
            echo "<p style='color:red'>Email must be in proper format</p>";
            $isValid = false;
        }
    } else {
        echo "<p style='color:red'>Email is required</p>";
        $isValid = false; 
    }

    // Password validation
    if (isset($_POST['password']) && !empty($_POST['password'])) {
        $passwordPattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{6,}$/"; 
        if(preg_match($passwordPattern, $_POST['password'])){
            $userPassword = $_POST['password'];
        } else {
            echo "<p style='color:red'>Password must be at least 6 characters, include letters and numbers.</p>";
            $isValid = false;
        }
    } else {
        echo "<p style='color:red'>Password is required.</p>";
        $isValid = false;
    }

    // Only run DB query if valid
    if($isValid){
        include "connection.php"; 

        $query = "SELECT * FROM users WHERE email='$userEmail' AND password='$userPassword'";
        $result = mysqli_query($connection, $query);
        $user = mysqli_fetch_assoc($result);

        if(mysqli_num_rows($result) == 1) {
            // $_SESSION['username'] = $user['name'];
            setcookie("username", "name",time() + 60*60*24);
            header("location: welcome.php");
        } else {
            echo "<p style='color:red'>Failed to login</p>";
        }

        mysqli_close($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login Form</title>
</head>
<body>
    <h2>Login Form</h2>

    <form action="" method="post">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"><br><br>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"><br><br>

        <input type="submit" value="Login" name="login"/>
    </form>
</body>
</html>

 