<?php

include "connection.php";

$query = "SELECT * FROM products";

$res = mysqli_query($connection, $query);




if(mysqli_num_rows($res) > 0) { ?>

<table border="1px solid black"  cellpadding:10px; style="border-collapse:collapse;">
    <tr>
        <th>S.N</th>
        <!-- <th>DB_Id</th> -->
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>isActive</th>
        <th>Action</th>
    </tr>
    <?php
        $i=1;
        while($row=mysqli_fetch_assoc($res)) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <!-- <td> <?php echo $row['Id']; ?> </td> -->
                <td> <?php echo $row['name']; ?> </td>
                <td> <?php echo $row['price']; ?> </td>
                <td> <?php echo $row['category']; ?> </td>
                <td> <?php echo $row['quantity']; ?> </td>
                <td> <?php echo $row['isActive']; ?> </td>
                <td>
                    <button><a href="edit-product.php?id=<?= $row['Id'];?>">Edit</a></button>
                </td>
                 <td>
                    <button><a href="delete-product.php?id=<?= $row['Id'];?>">Delete</a></button>
                </td>
            
            </tr>

       <?php } ?>

</table>

<?php } else{
    echo "Record not found";
}


?>