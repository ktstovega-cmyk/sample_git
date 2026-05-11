<?php
include "Fare.php";

if(isset($_POST['btn_compute'])){
    $new_age = $_POST['age'];
    $new_distance = $_POST['distance'];

    // INSTANTIATE THE CLASS (OBJECT)
    $fare = new Fare();

    // SETTERS (set values)
    $fare->setAge($new_age);
    $fare->setDistance($new_distance);
    $fare->setFare($new_age, $new_distance);

    
    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fare</title>
</head>
<body>
    <form action="" method="post">
        <input type="number" name="age" id="age" placeholder="Age" min="10" max="80">
        <br>
        <input type="number" name="distance" id="distance" placeholder="Distance" min="0">
        <br>
        <button type="submit" name="btn_compute">Compute</button>
        <br>
    </form>

    <?php
    echo "Age: " . $fare->getAge() . "<br>";
    echo "Distance: " . $fare->getDistance() . "<br>";
    echo "Fare: " . $fare->getFare() . "<br>";
    ?>

</body>
</html>