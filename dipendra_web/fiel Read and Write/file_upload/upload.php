
<?php
    echo "<pre>";
    print_r($_FILES);   //super globbal Array

    if(isset($_FILES['file'])){
       $fileName = $_FILES['file']['name'];
        $tempName = $_FILES['file']['tmp_name'];

        // uploads in subfolder "uploads"
        if(move_uploaded_file($tempName, 'uploads/'.$fileName)){
            echo "File Uploaded";
        }
        else{
            echo "File not uploaded";
        }

        //  // Save directly into file_upload folder
        // if(move_uploaded_file($tempName, $fileName)){
        //     echo "File Uploaded directly into file_upload folder!";
        // } else {
        //     echo "File not uploaded";
        // }


        // Save outside file_upload folder
        // if(move_uploaded_file($tempName, '../'.$fileName)){
        //     echo "File uploaded outside file_upload folder!";
        // } else {
        //     echo "File not uploaded";
        // }

         // Save into File_Read folder (outside file_upload)
    // if(move_uploaded_file($tempName, '../File_Read/'.$fileName)){
    //     echo "File uploaded into File_Read folder!";
    // } else {
    //     echo "File not uploaded";
    // }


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
    </form>
</body>
</html>