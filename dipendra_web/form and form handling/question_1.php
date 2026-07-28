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
        <label for="name">Name</label>
        <input type="text" name="name" id="name">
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
        <input type="submit" value="Save" name="save">
        <input type="reset" value="clear">
    </form>



    <?php   
    print_r($_POST);
    if(isset($_POST['save'])) {

         $name = $_POST['name'];
         $age = $_POST['age'];
         $password = $_POST['password'];
         $gender = $_POST['gender'];
         $hobbies = $_POST['hobbies'];
         $faculty = $_POST['faculty'];
         $note = $_POST['note'];


        echo "<br> Name: $name";
        echo "<br> Age: $age";
        echo "<br> Password: $password";
         echo "<br> Gender: $gender";
        print_r($hobbies);
        echo "<br>Faculty: $faculty <br>";
        echo "Note: $note";

    }

?>
</body>
</html>