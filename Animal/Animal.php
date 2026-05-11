
<?php
class Animal {
    protected $name;
    protected $species;
    protected $breed;

    public function getName(){
        return $this->name;
    }

    public function introduction(){
        echo "Hello there! My name is {$this->name}. I am a <b>{$this->species}</b>, and my breed id <b>{$this->breed}</b>";
    }

    
}
?>