<?php
    class Fare {
        private $age;
        private $distance;
        private $fare;


        

        public function setAge($new_age){
            $this->age = $new_age;
        }

        public function getAge(){
            return $this->age;
        }

        public function setDistance($new_distance){
            $this->distance = $new_distance;
        }

        public function getDistance(){
            return $this->distance;
        }

        public function setFare($new_age, $new_distance){
            if ($new_age < 60){
                if ($new_distance <= 4){
                    $this->fare = 8;
                }else{
                    $this->fare = 8 + $new_distance - 4;
                }
            }else{
                if ($new_distance <= 4){
                    $this->fare = 6.4;
                }else{
                    $this->fare = (8 + $new_distance - 4) * 0.8;
                }
            }
        }

        public function getFare(){
            return $this->fare;
        }

        
    }
?>