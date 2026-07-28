<!-- Display the name and price of all cart's items
Find the cheapest item
Find the expensive item
Find the average of the items
Find the sum of all items
 -->

 <?php
 $cart = [
        "rice" => -1000,
        "oil" => 500,
        "sugar" => 200,
        "fruits" => 1200
 ];

 foreach($cart as $item => $price) {
    echo "$item : $price<br>";
 }
                
?>




<?php 
    $cheapest = PHP_INT_MAX;
    $expensive = PHP_INT_MIN;
    $average = 0;
    $sum = 0;
    $count = count($cart);
foreach($cart as $item => $price) {

        if($price > $expensive){
            $expensive = $price;
            $expensive_item = $item;
        }
        if($price < $cheapest){
            $cheapest = $price;
            $cheapest_item = $item;
        }

        $sum += $price; 

}
       $average = $sum / $count;
       echo "<br>";
       echo "Cheapest item = $cheapest_item<br>";
        echo "Expensive item = $expensive_item<br>";    
        echo "Total Sum = $sum<br>";
        echo "Average = $average";

?>

