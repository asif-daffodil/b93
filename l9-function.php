<?php  
    function myInfo ($msg1 = "Hi", $msg2 = "there") {
        return "$msg1 $msg2!\n";
    };

    echo myInfo ("Hello", "World");
    echo myInfo ("Hello", "Universe");
    echo myInfo ();
    echo myInfo ("Hello");
    echo myInfo (msg2:"Hello");

    $myFunc = fn () => 786;

    echo $myFunc();
?>