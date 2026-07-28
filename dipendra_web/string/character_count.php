<!-- If word is PROGRAMMING then output should be like this, number of characters
p-2 
R-2 
O-1 
G - 2
A - 1 
M - 2
N - 1
I - 1 -->

<?php
$word = "PROGRAMMING";
$word = strtoupper($word);

$counts = []; // associative array

for ($i = 0; $i < strlen($word); $i++) {
    $char = $word[$i];

    // check if character already exists in keys
    if (in_array($char, array_keys($counts))) {
        $counts[$char]++; // increment
    } else {
        $counts[$char] = 1; // first time
    }
}

foreach ($counts as $char => $count) {
    echo $char . " - " . $count . "<br>";
}
?>
