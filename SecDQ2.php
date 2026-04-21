<?php

$number = 5; 

echo "Number: $number <br>";

if ($number % 2 == 0) {
    echo "The number $number is: Even <br><br>";
} else {
    echo "The number $number is: Odd <br><br>";
}


echo "Multiplication Table for $number: <br>";
for ($i = 1; $i <= 10; $i++) {
    $result = $number * $i;
    echo "$number x $i = $result <br>";
}
?>
