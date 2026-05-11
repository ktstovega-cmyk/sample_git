<?php

class Fruit {
    // Properties (variables) - storage
    // Private visibility - means the property can only be accessed from inside the class
    public $name;
    private $price;
    
    // constructor - special method that is automatically called when an object is created
    public function __construct($new_name, $new_price) {
        $this->name = $new_name;
        $this->price = $new_price;
    }

    // Methods (functions) - represent actions and behaviors
    // public visibility - means the method can be accessed from outside and inside the class
    public function showInfo() {
        echo "Name: {$this->name}<br>";
        echo "Price: {$this->price}<br>";
    }

    public function calculateWithVat() {
        return $this->price * 1.12;
    }

    public function describeTotalPrice() {
        return "The {$this->name} costs {$this->calculateWithVat()}";
    }

    // SETTERS AND GETTERS
    // setter - change or set data
    // getter - retrieve or get data

    public function setName($new_name) {
        $this->name = $new_name;
    }

    public function getName() {
        return $this->name;
    }

    public function setPrice($new_price) {
        if ($new_price < 0) {
            echo "Price cannot be negative.";
        }else{
            $this->price = $new_price;
        }
    }

    public function getPrice() {
        return $this->price;
    }
}
// $mango = new Fruit;
// $apple->name = "Apple"; // Error: cannot access private property.
// $mango = new Fruit("Mango", 15);

// Object
// object is an instance of a class and object is came from the class
$apple = new Fruit("Apple", 10);
$melon = new Fruit("Melon", 20);
$pineapple = new Fruit("Pineapple", 30);
$strawberry = new Fruit("Strawberry", 40);


// $mango->showInfo();
$apple->showInfo();
$melon->showInfo();
$pineapple->showInfo();
$strawberry->showInfo();


// Access public methods
// $apple->setName("Apple");
// $apple->setPrice(10);
// echo $apple->getName() . "<br>";
// echo $apple->getPrice() . "<br>";

// $melon->setName("Melon");
// $melon->setPrice(20);
// echo $melon->getName() . "<br>";
// echo $melon->getPrice() . "<br>";

// $pineapple->setName("Pineapple");
// $pineapple->setPrice(30);
// echo $pineapple->getName() . "<br>";
// echo $pineapple->getPrice() . "<br>";

// $strawberry->setName("Strawberry");
// $strawberry->setPrice(40);
// echo $strawberry->getName() . "<br>";
// echo $strawberry->getPrice() . "<br>";

?>