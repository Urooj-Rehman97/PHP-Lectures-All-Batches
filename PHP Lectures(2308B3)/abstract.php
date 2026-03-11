<?php
abstract class personal{
    protected $name = "employee_name";
    abstract function demo($a,$b);
    }

class depart extends personal{
    function demo($c,$d){
        echo "Hello ".$this->name;
    }
}

$depart = new depart;
$depart->demo(7,8);
?>