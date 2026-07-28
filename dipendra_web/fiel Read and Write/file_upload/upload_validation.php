<?php
    // echo "<pre>";
    // print_r($_FILES);   //super globbal Array
    $message = "";

    if(isset($_FILES['file']))
    {
        $fileName = $_FILES['file']['name'];
        $tempName = $_FILES['file']['tmp_name'];
        $error = $_FILES['file']['error'];
        $size = $_FILES['file']['size'];
        $type = $_FILES['file']['type'];

        $maxSize = 2*1024*1024;

        $allowedExtension = [' jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $isValid = true;

        if($error == 4) {
                // $message = "Please select a file";
                echo "<p style='color:red;'> Please select a file </p>";
                $isValid = false;
        } elseif ($size > $maxSize) {
                $message = "File size should be 2 MB or less";
                $isValid = false;
        } elseif (!in_array($extension, $allowedExtension)) {
                $message = "Only JPEG and PNG files are allowed";
                $isValid = false;
        }

    
        // uploads in subfolder "uploads"
        if($isValid){

            if(move_uploaded_file($tempName, 'uploads/'.$fileName)){
                $message = "File Uploaded successfully";
            }
            else{
                $message =  "File not uploaded";
            }

        }
        

    

    }
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload a file</title>
</head>
<body>
    <form enctype="multipart/form-data" method="post">

        <fieldset>
            <legend>Upload a file</legend>
            
            <label for="file">File</label>
            <input type="file" name="file" id="file"/><br><br>
            <input type="submit" value="Upload" name="upload"/>
        </fieldset>

    <?php 
        if ($message) { 
            $color = (stripos($message, 'successfully') !== false) ? 'green' : 'red';
             ?>
             <p style="color: <?php echo $color; ?> ;">  <?php echo $message; ?> </p> 
        <?php } ?>
    

    </form>
</body>
</html>