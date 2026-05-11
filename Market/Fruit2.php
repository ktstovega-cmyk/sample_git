<?php
require_once "Market.php";
class Fruit2 extends Market {
    // properties (variables)
    private $color;
    private $taste;

    public function __construct($store_name, $product_name, $price, $color, $taste){
        $this->store_name = $store_name;
        $this->product_name = $product_name;
        $this->price = $price;
        $this->color = $color;
        $this->taste = $taste;
    }

    public function announce() {
        return "Enjoy fresh {$this->color} and {$this->taste} {$this->product_name} for just \${$this->price}!<br><br>";
    }

    public function displayDetails() {
        return "<b>Price</b> $" . $this->price . "<br>" . 
               "<b>Color</b> " . $this->color . "<br>" .
               "<b>Taste</b> " . $this->taste . "<br>";
    }
}
?>