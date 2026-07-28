<?php
    echo "<h1>Countries<h1>";
    
    

    $countries = [
        [
            "name" => "Nepal",
            "capital" => "Kathmandu",
            "continent" => "Asia",
            "population" => "30 million",
            "currency" => "Rupee"

        ],
        [
           "name" => "Japan",
            "capital" => "Tokyo",
            "continent" => "Asia",
            "population" => "125 million",
            "currency" => "Yen"

        ],
        [
            "name" => "Germany",
            "capital" => "Berlin",
            "continent" => "Europe",
            "population" => "83 million",
            "currency" => "Euro"

        ],
        [
            "name" => "Brazil",
            "capital" => "Brasilia",
            "continent" => "South America",
            "population" => "214 million",
            "currency" => "Real"
        ],
        [
            "name" => "Australia",
            "capital" => "Canberra",
            "continent" => "Oceania",
            "population" => "26 million",
            "currency" => "Dollar"

        ]
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Countries_table</title>
    
    
</head>
<body>
    <table border=1px solid black; cellspacing="5"; cellpadding="5"; style="border-collapse:collapse;">
        <tr>
            <th>S.N.</th>
            <th>Name</th>
            <th>Capital</th>
            <th>Continent</th>
            <th>Population</th>
            <th>Currency</th>
        </tr>

        <?php
            $i = 1;
            foreach($countries as $country) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <td> <?php echo $country['name']; ?> </td>
                <td> <?php echo $country['capital']; ?> </td>
                <td> <?php echo $country['continent']; ?> </td>
                <td> <?php echo $country['population']; ?> </td>
                <td> <?php echo $country['currency']; ?> </td>

            </tr>

           <?php } ?>

    </table>
</body>
</html>