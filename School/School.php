<?php
class School {
    private $name;
    private $level;
    private $unit;
    private $lab;
    private $price;

    
    public function setName($new_name){
        $this->name = $new_name;
    }

    public function getName() {
        return $this->name;
    }

    public function setLevel($new_level){
        $this->level = $new_level;
    }

    public function getLevel() {
        return $this->level;
    }

    public function setUnit($new_unit){
        $this->unit = $new_unit;
    }

    public function getUnit() {
        return $this->unit;
    }

    public function setLab($new_lab){
        $this->lab = $new_lab;
    }

    public function getLab() {
        return $this->lab;
    }

    public function setPrice($new_level, $new_unit, $new_lab){
        if($new_lab == "with_lab"){
            if($new_level == "1"){
                $this->price = 550 * $new_unit + 3359;
            }if($new_level == "2"){
                $this->price = 630 * $new_unit + 4000;
            }if($new_level == "3"){
                $this->price = 470 * $new_unit + 2890;
            }if($new_level == "4"){
                $this->price = 501 * $new_unit + 2890;
            }
        }else{
            if($new_level == "1"){
                $this->price = 550 * $new_unit;
            }if($new_level == "2"){
                $this->price = 630 * $new_unit;
            }if($new_level == "3"){
                $this->price = 470 * $new_unit;
            }if($new_level == "4"){
                $this->price = 501 * $new_unit;
            }
        }
    }

    public function getPrice() {
        return $this->price;
    }
}
?>