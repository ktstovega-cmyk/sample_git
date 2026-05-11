<?php
class Market {
    // PROPERTIES
    protected $score_name;
    protected $product_name;
    protected $price;

    // METHOD
    public function openStore() {
        echo "<b>{$this->store_name}</b> is now open! Selling frresh {$this->product_name}";
    }
}
?>