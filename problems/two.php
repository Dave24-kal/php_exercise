<?php
$sentence = "I love PHP and I love coding";


$words = explode(" ", $sentence);

$unique_words = array_unique($words);

$new_sentence = implode(" ", $unique_words);

echo $new_sentence;
?>
