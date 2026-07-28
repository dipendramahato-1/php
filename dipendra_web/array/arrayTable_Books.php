<?php
    echo "<h1>Books<h1>";
    
    

    $books = [
        [
            "title" => "The Pragmatic Programmer",
            "author" => "Andrew Hunt",
            "year" => 1999,
            "pages" => 352,
            "price" => "$45"

        ],
        [
            "title" => "Clean Code",
            "author" => "Robert C.Martin",
            "year" => 2008,
            "pages" => 464,
            "price" => "$40"

        ],
        [
            "title" => "Introduction to Algorithms",
            "author" => "Thomas H. Cormen",
            "year" => 2009,
            "pages" => 1312,
            "price" => "$80"

        ],
        [
            "title" => "The Mythical Man-Month",
            "author" => "Fred Brooks",
            "year" => 1975,
            "pages" => 322,
            "price" => "$35"

        ],
        [
            "title" => "Refactoring",
            "author" => "Martin Fowler",
            "year" => 1999,
            "pages" => 448,
            "price" => "$50"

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
    <table border=1px solid black; style="border-collapse:collapse;">
        <tr>
            <th>S.N.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Pages</th>
            <th>Price</th>
        </tr>

        <?php
            $i = 1;
            foreach($books as $book) { ?>
            <tr>
                <td> <?php echo $i++; ?> </td>
                <td> <?php echo $book['title']; ?> </td>
                <td> <?php echo $book['author']; ?> </td>
                <td> <?php echo $book['year']; ?> </td>
                <td> <?php echo $book['pages']; ?> </td>
                <td> <?php echo $book['price']; ?> </td>

            </tr>

           <?php } ?>

    </table>
</body>
</html>