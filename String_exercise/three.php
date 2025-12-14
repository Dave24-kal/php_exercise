<?php

$text = "I love PHP programming";

$position = strpos($text, "PHP");


if ($position !== false) {
    echo "The word 'PHP' is found at position: " . $position;
} else {
    echo "The word 'PHP' was not found in the string.";
}
?>
