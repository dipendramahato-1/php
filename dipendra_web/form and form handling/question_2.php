<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>
</head>
<body>
     <form action="" method="post">
     <label for="number">Number</label>   
     <input type="number" id="number" name="number">
    <br>
     <input type="submit" value="Calculate" name="save">
     </form>    


     <?php
     
        if(isset($_POST['save'])) 
        {

             $number = $_POST['number'];
             echo "Multiplication of $number";
        }

        
        
     ?>
    
    <table border=1px solid black cellspacing=0 cellpadding=5>
       
        <?php 
        if(isset($number)){
            $num = $number;
        }
        for($i=1;$i<=10;$i++) { ?>

        <tr> 
            <td> <?php echo $num ?> </td>
            <td> <?php echo "*" ?> </td>
            <td> <?php echo $i ?> </td>
            <td> <?php echo "=" ?> </td>
            <td> <?php echo $i * $num ?> </td>
        </tr> 

       <?php } ?>
        
    
    </table>



</body>
</html>