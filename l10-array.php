<?php  
    // index array
    // $cities = array("Dhaka", "Khulna", "Bogura", "Barishal");
    $cities = ["Dhaka", "Khulna", "Bogura", "Barishal"];
    echo $cities[0];
    echo "\n";
    print_r($cities);
    echo "\n";

    // Associative array
    $studetnInfo = ["name" => "Sahil", "gender" => "male", "city" => "Kalkata"];
    echo $studetnInfo["name"];
    echo "\n";
    print_r($studetnInfo);
    echo "\n";

    // Multidimontional array
    $myStudents = [["Shahil", "Kalkata"], ["Shakil", "Rongpur"], ["Trisha", "Lokkhipur"]];
    echo $myStudents[2][0];
    echo "\n";
    print_r($myStudents);
?>