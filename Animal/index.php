<?php
require_once "Bird.php";
require_once "Cat.php";
require_once "Dog.php";

if(isset($_POST['btn_submit'])){
    $name = $_POST['name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];

    if($species == 'Dog'){
        $animal = new Dog($name, $breed);
    }elseif($species == 'Cat'){
        $animal = new Cat($name, $breed);
    }else{
        $animal = new Bird($name, $breed);
    }

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Kingdom</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container">
        <div class="w-50 mx-auto">
            <card class="row justify-content-center mt-5 border border-primary rounded">
                <h3 class="fw-bold text-primary text-center mt-4">Animal Kingdom</h3>
                <form action="" method="post" class="px-5">
                    <div class="row mt-3">
                        <div class="col">
                            <label for="name" class="form-label fw-bold">Name:</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <label for="species" class="label-form fw-bold">Species:</label>
                        </div>
                        <div class="col-6">
                            <label for="breed" class="label-form fw-bold">Breed:</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <select name="species" id="species" class="form-select">
                                <option value="" hidden>Select a Species:</option>
                                <option value="Dog">Dog</option>
                                <option value="Cat">Cat</option>
                                <option value="Bird">Bird</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <input type="text" name="breed" id="breed" class="form-control">
                        </div>
                    </div>
                    <div class="row my-4">
                        <div class="col">
                            <input type="submit" value="Submit" name="btn_submit" class="bg-primary text-light form-control">
                        </div>
                    </div>
                </form>
            </card>
        </div>
        <div class="w-50 mx-auto mt-5">
            <card class="row justify-content-center border border-danger rounded px-5 py-3">
                <div>
                    <?php
                    echo "<b class='h3 text-danger'>" . $animal->getName() . "</b><br>";
                    echo $animal->introduction();
                    echo "<p class='text-danger'>" . $animal->speak() . "</p>";
                    ?>
                </div>
            </card>
        </div>
    </main>
</body>
</html>