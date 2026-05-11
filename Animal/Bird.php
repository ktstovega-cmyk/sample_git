<?php

require_once "Animal.php";

class Bird extends Animal {
    public function __construct($name, $breed){
        $this->name = $name;
        $this->breed = $breed;
        $this->species = "Bird";
    }

    public function speak(){
        return "<b class='text-danger h3'>{$this->name}</b> <span class='h4'>says: </span><span class='h3'>Tweet</span>";
    }
}

?>