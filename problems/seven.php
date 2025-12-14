<?php
$array = ["apple", "", null, "banana"];


$filtered = array_filter($array, function($value) {
    return !is_null($value) && $value !== "";
});


$filtered = array_values($filtered);

print_r($filtered);
?>
