<?php
    $products = [
        [
            "name" =>"Laptop",
            "price" =>50000 ,
            "quantity" => 2,
            "discount" => 10
        ],
        [
            "name" => "Mouse",
            "price" => 1000,
            "quantity" => 5,
            "discount" =>5 
        ],
        [
            "name" => "Keyboard",
            "price" => 2500,
            "quantity" =>3 ,
            "discount" => 8
        ],
        [
            "name" => "Monitor",
            "price" => 20000,
            "quantity" => 1,
            "discount" => 12
        ],
        [
            "name" => "Printer",
            "price" => 15000,
            "quantity" => 2,
            "discount" => 15
        ],
    ];

    
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management System</title>
</head>
<body>
    <h1>Sales Management System</h1>
    <table border=1px solid black; cellpadding=10 cellspacing=10 style="border-collapse:collapse;">
        <tr>
            <th>Product Name</th>
            <th>Unit Price</th>
            <th>Quantity Sold</th>
            <th>Discount(%)</th>
            <th>Gross Amount</th>
            <th>Discount Amount</th>
            <th>Net Amount</th>
        </tr>

        <?php
            foreach($products as $product) {
        ?>
                <tr>
                    <td> <?php echo $product["name"]; ?> </td>
                    <td> <?php echo $product["price"]; ?> </td>
                    <td> <?php echo $product["quantity"]; ?> </td>
                    <td> <?php echo $product["discount"]; ?> </td>
                    <td>
                        <?php
                            $gross_amount = $product["price"] * $product["quantity"];
                            echo $gross_amount;
                        ?>
                    </td>
                    <td>
                        <?php
                            $discount_amount = $gross_amount * $product["discount"]/100;
                            echo $discount_amount;
                        ?>
                    </td>
                    <td>
                        <?php
                            echo $gross_amount - $discount_amount;
                        ?>
                    </td>
                </tr>        
           <?php } ?>

    </table>
    
        <?php
            $total_gross = 0;
            $total_discount = 0;
            $total_netSales = 0;
            $highest_net = 0;
            $total_products = count($products);

            foreach($products as $product){
                $gross = $product["price"] * $product["quantity"];
                $discount = $gross * $product["discount"] / 100;
                $net_sales = $gross - $discount;

                $total_gross += $gross;
                $total_discount += $discount;
                $total_netSales += $net_sales;

                if($net_sales > $highest_net){
                    $highest_net = $net_sales;
                    $highest_product = $product["name"];
                }
            }

            $average_net = $total_netSales / $total_products;

            
        ?>

        <h2>Sales Report Summary</h2>
        <table border=1px solid black; cellpadding=10 cellspacing=10 style="border-collapse:collapse;">
            <tr>
                <td> <?php echo "Total Gross Sales"; ?> </td>
                <td> <?php echo $total_gross; ?> </td>
            </tr>
             <tr>
                <td> <?php echo "Total Discount GIven"; ?> </td>
                <td> <?php echo $total_discount; ?> </td>
            </tr>
             <tr>
                <td> <?php echo "Total Net Sales"; ?> </td>
                <td> <?php echo $total_netSales; ?> </td>
            </tr>
             <tr>
                <td> <?php echo "Highest Net Product"; ?> </td>
                <td> <?php echo $highest_product . " ($highest_net)" ?> </td>
            </tr>
             <tr>
                <td> <?php echo "Average Net Sales"; ?> </td>
                <td> <?php echo $average_net; ?> </td>
            </tr>
        </table>
        


</body>
</html>
