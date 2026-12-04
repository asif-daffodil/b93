<?php  
    // local scope
    function myFunction() {
        $x = 5; // local variable
        echo "The value of x inside the function is: $x\n";
    }
    myFunction();

    // global scope
    $y = 10; // global variable
    function myGlobalFunction() {
        global $y; // access global variable
        echo "The value of y inside the function is: $y\n";
    }
    myGlobalFunction();

    // static scope
    function myStaticFunction() {
        static $z = 0; // static variable
        $z++;
        echo "The value of z inside the function is: $z\n";
    }
    myStaticFunction();
    myStaticFunction();
    myStaticFunction();

// Closure scope
    $message = "Hello, World!";
    $myClosure = function() use ($message) {
        echo "The message inside the closure is: $message\n";
    };
    $myClosure();

// multiple clousures
    $greeting = "Hello";
    $name = "John";
    $myClosure2 = function() use ($greeting, $name) {
        echo "$greeting, $name!\n";
    };
    $myClosure2();

// Arrow function
    $city = "Dhaka";
    $myArrowFunction = fn() => "The city is: $city\n";
    echo $myArrowFunction();
?>