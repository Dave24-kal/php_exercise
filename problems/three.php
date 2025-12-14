<?php
$sentence = "Learning PHP is interesting";


$words = str_word_count($sentence, 1);


$lengths = array_map('strlen', $words);


$max_length_index = array_search(max($lengths), $lengths);


$longest_word = $words[$max_length_index];

echo $longest_word;
?>
