<?php
include "Fruit.php";

if(isset($_POST['btn_submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // INSTANTIATE THE CLASS (OBJECT)
    $fruit = new Fruit();

    // SETTERS (set values)
    $fruit->setName($name);
    $fruit->setPrice($price);

    // GETTERS(get values)
    echo "Name: " . $fruit->getName() . "<br>";
    echo "Price: " . $fruit->getPrice() . "<br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit OOP</title>
</head>
<body>
    <form action="" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name">

        <br>

        <label for="price">Price:</label>
        <input type="text" name="price" id="price">

        <br>

        <button type="submit" name="btn_submit">Submit</button>
    </form>
</body>
</html>