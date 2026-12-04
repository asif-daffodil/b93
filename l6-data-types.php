<?php  
    // String Data Type
    $data = "Hello, World!";
    var_dump($data);

    // Integer Data Type
    $data = 42;
    var_dump($data);

    // Float Data Type
    $data = 3.14;
    var_dump($data);

    // Boolean Data Type
    $data = true;
    var_dump($data);

    // Array Data Type
    $data = array("apple", "banana", "cherry");
    var_dump($data);

    // Object Data Type
    class Person {
        public $name;
        public $age;

        public function __construct($name, $age) {
            $this->name = $name;
            $this->age = $age;
        }
    }

    $data = new Person("John", 30);
    var_dump($data);

    // NULL Data Type
    $data = NULL;
    var_dump($data);

    // Resource Data Type
    $data = fopen("./l1-php-blobk.php", "r");
    var_dump($data);
?>
