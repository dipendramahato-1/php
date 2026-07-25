<?php 
    /** @varchar mysqli $connection */
    include "connection.php";

    $id = $_GET['id'];
    $sql = "SELECT * FROM products where id=$id";

    $res = mysqli_query($connection, $sql);
    $product = mysqli_fetch_assoc($res);

    if(isset($_POST['register'])){
        //Read the form values

        $isValid = true;

        if(isset($_POST['name']) && !empty(trim($_POST['name'])))
        {
            
            $fullName = $_POST['name'];
            
        }else{
             echo "<p style = 'color:red;' >Name cannot be empty</p> ";
            $isValid = false;
        }

        if(isset($_POST['price']) && !empty($_POST['price']))
        {
            
            if($_POST['price'] >= 0)
            {
                $price = $_POST['price'];
            } else 
            {
                echo "<p style='color:red'>Price cannot be negative</p>";
                $isValid = false;
            }
        
        } else {
        
                echo "<p style='color:red'>Price is required</p>";
                $isValid = false; 
        }
        
        if ( isset($_POST['category']) && !empty($_POST['category'])) 
        {
            $category = $_POST['category'];
        } 
        else {
            echo "<p style='color:red'>Category must be mentioned.</p>";
                
            $isValid = false;
        }


        if ( isset($_POST['quantity']) && !empty($_POST['quantity'])) 
        {
            
            if($_POST['quantity'] >= 0)
            {
                $quantity = $_POST['quantity'];
            } else 
            {
                echo "<p style='color:red'>Quantity cannot be negative</p>";
                $isValid = false;
            }
        } 
        else {
            echo "<p style='color:red'>Quantity is required.</p>";
                
            $isValid = false;
        }

        $isActive = isset($_POST['active']) ? 1 : 0;

         if($isValid)
        {
            $query = "UPDATE products SET name ='$fullName', price='$price', category='$category', quantity='$quantity', isActive='$isActive'  WHERE id=$id  ";
            $result = mysqli_query($connection, $query);
            if($result)
            {
                echo "Product updated successfully";
            }
            else{
                echo "Failed to update";
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Registration</title>
</head>
<body>
    <h2>Product Register</h2>

    <form action="" method="post">
        <!-- <label for="id">Id</label>
        <input type="number" name="id" id="id"/> -->

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value ="<?= $product['name']?>"/> <br><br>

        <label for="price">price</label>
        <input type="text" id="price" name="price"  value ="<?= $product['price']?>"><br><br>

        <label for="category">Category</label>
       <select name="category" id="category">
            <option value="">Select</option>
            <option value="electronic" <?= $product['category']=='electronic'?'selected':'' ?>>Electronics</option>
            <option value="clothing" <?= $product['category']=='clothing'?'selected':'' ?>>Clothing</option>
            <option value="book" <?= $product['category']=='book'?'selected':'' ?>>Books</option>
            <option value="furniture" <?= $product['category']=='furniture'?'selected':'' ?>>Furniture</option>
            <option value="sport" <?= $product['category']=='sport'?'selected':'' ?>>Sports</option>
        </select><br><br>


        <label for="quantity">Quantity</label>
        <input type="number" name="quantity" id="quantity"  value ="<?= $product['quantity']?>" ><br><br>

        <input type="checkbox" id="active" name="active" value="1" <?= $product['isActive'] ? 'checked' : '' ?>>
        <label for="active">Active</label><br><br>

        <input type="submit" value="Update" name="register"/>


    </form>

</body>
</html>