<?php

require_once "Fruit2.php";
require_once "Meat.php";

$orina_store = new Fruit2("Orina's Mangoes", "Mangoes", 1.99, "Yellow", "Sweet");
$kanna_store = new Fruit2("Kanna's Apples", "Apples", 0.99, "Red", "Crisp");
$miku_store = new Meat("Miku's Meats", "Steak", 15.99, "Beef", "Ribeye");

echo $orina_store->openStore();
echo $orina_store->announce();
echo $orina_store->displayDetails();

echo "<br>";

echo $kanna_store->openStore();
echo $kanna_store->announce();
echo $kanna_store->displayDetails();

echo "<br>";

echo $miku_store->openStore();
echo $miku_store->announce();
echo $miku_store->displayDetails();

?>