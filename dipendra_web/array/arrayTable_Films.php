<?php
    echo "<h1>Films<h1>";
    
    

    $films = [
        [
            "title" => "Inception",
            "director" => "Christopher Nolan",
            "year" => 2010,
            "genre" => "Sci-Fi",
            "rating" => 8.8

        ],
        [
            "title" => "The Dark Knight",
            "director" => "Christopher Nolan",
            "year" => 2008,
            "genre" => "Action",
            "rating" => 9


        ],
        [
            "title" => "Parasite",
            "director" => "Bong Joon-ho",
            "year" => 2019,
            "genre" => "Thriller",
            "rating" => 8.5


        ],
        [
            "title" => "Interstellar",
            "director" => "Christopher Nolan",
            "year" => 2014,
            "genre" => "Sci-Fi",
            "rating" => 8.7

        ],
        [
            "title" => "The Godfather",
            "director" => "Francis Food Coppola",
            "year" => 1972,
            "genre" => "Crime",
            "rating" => 9.2


        ]
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books_table</title>
    
    
</head>
<body>
    <table border=1px solid black; cellspacing="5"; cellpadding="5"; style="border-collapse:collapse;">
        <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Director</th>
            <th>Year</th>
            <th>Genre</th>
            <th>Rating</th>
        </tr>

        <?php
            $i = 1;
            foreach($films as $film) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <td> <?php echo $film['title']; ?> </td>
                <td> <?php echo $film['director']; ?> </td>
                <td> <?php echo $film['year']; ?> </td>
                <td> <?php echo $film['genre']; ?> </td>
                <td> <?php echo $film['rating']; ?> </td>

            </tr>

           <?php } ?>

    </table>
</body>
</html>