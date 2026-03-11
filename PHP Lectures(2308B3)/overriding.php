<?php
class base{
    public $name = "Hypertext Preprocessor";
    public function demo($a,$b){
       echo "<br>The product of value a and b is: ".$result = $a*$b;
    }
}

class derived extends base{
    public $name = "OOP Concepts";
    public function demo($a,$b){
        echo "<br>The addition of value a and b is: ".$result = $a+$b;
     }

}

$display = new derived;
echo $display->name;
$display->demo(4,6);

$parent = new base;
echo "<br>".$parent->name;
$parent->demo(8,9);
?>