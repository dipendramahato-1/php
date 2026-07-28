<?php

include "connection.php";

$query = "SELECT * FROM users";

$res = mysqli_query($connection, $query);

// $row = mysqli_fetch_assoc($res);    //Returns associative array
// $row = mysqli_fetch_array($res, MYSQLI_ASSOC);     //Returns associative array
// $row = mysqli_fetch_array($res, MYSQLI_NUM);     //Returns indexed array
// $row = mysqli_fetch_array($res);     // Returns both array




if(mysqli_num_rows($res) > 0) { ?>


<table border="1px solid black" style="border-collapse:collapse; cellpadding:5px;">
    <tr>
        <th>S.N</th>
        <!-- <th>Database_ID</th> -->
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Active</th>
        <th colspan="2">Action</th>
    </tr>
    <?php
        $i=1; 
        
        while($row=mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <!-- <td> <?php echo $row['Id']; ?> </td> -->
                <td> <?php echo $row['name']; ?> </td>
                <td> <?php echo $row['email']; ?> </td>
                
                <td> <?php echo $row['password']; ?> </td>
                <td> <?php echo $row['active'] == 1 ? 'Active' : 'Inactive';; ?> </td>
                

                <td>
                    <button><a href="edit-user.php?uid=<?= $row['id'];?>">Edit</a></button>
                </td>
                <td>
                    <button><a href="delete-user.php?uid=<?= $row['id'];?>">Delete</a></button>
                </td>
            
            </tr>

       <?php } ?>

</table>

<?php } else{
    echo "Record not found";
}


?>