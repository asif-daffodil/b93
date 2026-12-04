<?php  
    // String functions
    $str = "Hello, World!";
    echo strlen($str) . "\n"; // length of the string
    echo strtoupper($str) . "\n"; // convert to uppercase
    echo strtolower($str) . "\n"; // convert to lowercase
    echo substr($str, 0, 5) . "\n"; // extract substring
    echo str_replace("World", "PHP", $str) . "\n"; // replace substring
    // print_r(str_split($str, 5)); // split string into an array
    echo str_word_count($str) . "\n"; // count words in the string
    echo str_shuffle($str) . "\n"; // shuffle the string
    echo strrev($str) . "\n"; // reverse the string
?>