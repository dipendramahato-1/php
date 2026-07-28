<!-- Create a form with studentName and assignment file. 
Accept only pdf and .docs. Save the uploaded file in assignment. 
store the students detatils in student.txt; Validate all the fields
 
Display like this in student.txt file 

John 20 array.docx -->

<?php
    if(isset($_POST['submit']) && isset($_FILES['file']))
    {
       
        $isValid = true;

        $studentName = $_POST['name'];
       $fileName = $_FILES['file']['name'];
       $error = $_FILES['file']['error'];
       $tempName = $_FILES['file']['tmp_name'];

       $studentNamePattern = '/^[A-Za-z\s]+$/';

       if(empty(trim($studentName)))
        {
            echo "<p style = 'color:red;' >Username cannot be empty</p> ";
            $isValid = false;
       }
       else if(!preg_match($studentNamePattern, $studentName))
       {
            echo "<p style='color:red'>Only Alphabet is allowed</p>";
            $isValid = false;
       }

       $allowedExtension = ['pdf', 'docx'];
       $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

       if($error === 4)
        {
            echo "<p style='color:red;'>File must be selected</p>";
            $isValid = false;
        }
        else if(!in_array($extension, $allowedExtension)){
                echo "<p style='color:red' >Only pdf and docx file is allowed</P>";
                $isValid = false;
        };
        

    if ($isValid) 
    {
        // Save file in "assignment" folder
        if (!is_dir("assignment")) {
            mkdir("assignment");
        }

        if (move_uploaded_file($tempName, "assignment/" . $fileName)) {
            // Append student details to student.txt
            $file = fopen("student.txt", "a");
            fwrite($file, $studentName . " " . $fileName . PHP_EOL);
            fclose($file);

            echo "<p style='color:green;'>File uploaded and details saved</p>";
        } else {
            echo "<p style='color:red;'>File upload failed</p>";
        }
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
    <form method="post" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name">
        <br><br>

        <label for="assignment">Assignment:</label>
        <input type="file" name="file" id="file"><br><br>

        <input type="submit" value="Submit" name="submit">
    </form>
</body>
</html>