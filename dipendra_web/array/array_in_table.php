<?php
$products = [
    [
        "name" => "Samsung",
        "price" => "$5000",
        "color" => "silver"
    ],
    [
        "name" => "Apple",
        "price" => "$1000",
        "color" => "orange"
    ],
    [
        "name" => "Vivo",
        "price" => "$4000",
        "color" => "brown"
    ]

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Table</title>
</head>
<body>
    
    <table border=1px solid black ; style ="border-collapse:collapse;">

        <tr>
            <th>S.N.</th>
            <th>Name</th> 
            <th>Price</th>
            <th>Color</th>
        </tr>

        <?php
            $i = 1;
            foreach($products as $product) {  ?>

                <tr>
                    <td><?php echo $i++; ?> </td>
                    <td> <?php echo $product["name"]; ?> </td>
                    <td> <?php echo $product["price"]; ?> </td>
                    <td> <?php echo $product["color"]; ?> </td>
                </tr>

            

            <?php } ?>


        
    </table>
</body>
</html>