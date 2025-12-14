<?php
$sentence = "PHP is great and PHP is fun";


$sentence_lower = strtolower($sentence);


$words = str_word_count($sentence_lower, 1);


$word_count = array_count_values($words);

print_r($word_count);
?>
