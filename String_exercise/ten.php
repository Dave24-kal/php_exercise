<?php

$text = "Hello world of PHP";

if (str_starts_with($text, "Hello")) {
    echo "The string starts with 'Hello'.<br>";
} else {
    echo "The string does not start with 'Hello'.<br>";
}

if (str_ends_with($text, "PHP")) {
    echo "The string ends with 'PHP'.";
} else {
    echo "The string does not end with 'PHP'.";
}
?>
