<?php

$text = "apple,banana,cherry";


$fruitsArray = explode(",", $text);
$newString = implode(" - ", $fruitsArray);


echo "Original String: " . $text . "<br>";
echo "Array Elements: ";
print_r($fruitsArray);
echo "<br>After implode(): " . $newString;
?>
