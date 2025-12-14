<?php
$array = ["name" => "Aliyu", "city" => "Addis"];

$upper_keys = array_change_key_case($array, CASE_UPPER);

print_r($upper_keys);
?>
