<?php

include "connection.php";

$query = "SELECT * FROM products";

$res = mysqli_query($connection, $query);



?>

<table border="1px solid black"  cellpadding:10px; style="border-collapse:collapse;">
    <tr>
        <th>S.N</th>
        <th>DB_Id</th>
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>isActive</th>
    </tr>
    <?php
        $i=1;
        while($row=mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <td> <?php echo $row['Id']; ?> </td>
                <td> <?php echo $row['name']; ?> </td>
                <td> <?php echo $row['price']; ?> </td>
                <td> <?php echo $row['category']; ?> </td>
                <td> <?php echo $row['quantity']; ?> </td>
                <td> <?php echo $row['isActive']; ?> </td>
            
            </tr>

       <?php } ?>

</table>