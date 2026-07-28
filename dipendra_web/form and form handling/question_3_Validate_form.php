<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username">

        <input type="submit" value="Login" name="login">
    </form>

    <?php
        if(isset($_POST['login']))
        {
            $isValid = true;
            if(
                isset($_POST['username']) &&
                !empty($_POST['username']) &&
                trim($_POST['username']) !== ""
            ){
                echo "Name: " . $_POST['username'];
            }
            else{
                $isValid = false;
                echo "Invalid input";
            }
        }

    ?>
</body>
</html>