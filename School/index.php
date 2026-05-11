


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Activity</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container">
        <div class="row justify-content-center">
            <div class="mt-3 col-3">
                <h2 class="text-center">REGISTRATION</h2>

                <div class="mt-4">
                    <form action="" method="post">
                        <div class="row">
                            <div class="col">
                                <label for="name" class="form-label">Student's Name</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="name" id="name" class="form-control">
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col">
                                <label for="level" class="form-label">Year Level</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <select name="level" id="level" class="form-select">
                                    <option value="" hidden>Choose your year level</option>
                                    <option value="1">year 1</option>
                                    <option value="2">year 2</option>
                                    <option value="3">year 3</option>
                                    <option value="4">year 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col">
                                <label for="unit" class="form-label">Total Units</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="number" name="unit" id="unit" class="form-control" max="23" placeholder="Maximum of 23">
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col">
                                <input type="radio" name="lab" id="with-lab" value="with_lab">
                                <label for="lab" class="form-label">With lab</label>
                            </div>
                            <div class="col">
                                <input type="radio" name="lab" id="without-lab" value="without_lab">
                                <label for="lab" class="form-label">Without lab</label>
                            </div>
                        </div>
                        <row class="mt-4">
                            <input type="submit" name="btn_submit" value="Submit" class="bg-dark text-white form-control">
                        </row>
                    </form>

                    <?php
                                    
                        include "School.php";

                        if(isset($_POST['btn_submit'])){
                            $new_name = $_POST['name'];
                            $new_level = $_POST['level'];
                            $new_unit = $_POST['unit'];
                            $new_lab = $_POST['lab'];

                            $school = new School();

                            $school->setName($new_name);
                            $school->setLevel($new_level);
                            $school->setUnit($new_unit);
                            $school->setLab($new_lab);
                            $school->setPrice($new_level, $new_unit, $new_lab);

                            
                        
                        echo "<div class='card mt-4'>";
                        echo "Student name: " . $school->getName() . "<br>";
                        echo "Year level: " . $school->getLevel() . "<br>";
                        echo "No. of units: " . $school->getUnit() . "<br>";
                        echo "Total Price: " . $school->getPrice() . "<br>";
                        echo "</div>";

                        }
                        

                        ?>            

                </div>
            </div>
        </div>
    </main>
    
</body>
</html>