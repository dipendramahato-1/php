 <?php
    $students = [
        "5001"=>[
            "name"=> "Dipendra Mahato",
            "class" => "BIM 4th",
            "marks" => [
                "math" =>100 ,
                "science" => 90 ,
                "english" => 85 
            ]
        ],
        "5002"=>[
            "name"=> "Tarun Sahani",
            "class" => "BIM 4th",
            "marks" => [
                "math" => 55,
                "science" => 70,
                "english" => 80
            ]
        ],
    ];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1px solid black; style="border-collapse:collape;">
    <tr>
        <th>Key</th>
        <th>Name</th>
        <th>Class</th>
        <th>Math</th>
        <th>Science</th>
        <th>English</th>
    </tr>

    <?php
        foreach($students as $key => $student) {
     ?>
            <tr>
                <td><?php echo $key; ?></td>
                <td><?php echo $student["name"]; ?></td>
                <td><?php echo $student["class"]; ?></td>
                <td><?php echo $student["marks"]["math"]; ?></td>
                <td><?php echo $student["marks"]["science"]; ?></td>
                <td><?php echo $student["marks"]["english"]; ?></td>
            </tr>       
       <?php } ?>

    </table>
</body>
</html>