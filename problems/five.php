<?php
$string = "level";


$cleaned = strtolower(preg_replace("/[^a-z]/", "", $string));


$reversed = strrev($cleaned);

if ($cleaned === $reversed) {
    echo "Palindrome";
} else {
    echo "Not a palindrome";
}
?>
