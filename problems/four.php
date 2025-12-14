<?php
$word = "Software engineering";


$word_lower = strtolower($word);


preg_match_all("/[aeiou]/", $word_lower, $vowel_matches);
$vowel_count = count($vowel_matches[0]);

$consonant_count = strlen(preg_replace("/[^a-z]/", "", $word_lower)) - $vowel_count;

echo "Vowels: $vowel_count, Consonants: $consonant_count";
?>
