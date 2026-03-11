<?php
class school{
   public $school_name;
    function __construct($n){
        $this->school_name = $n;
    }

    function display(){
        echo "Our School name is: ".$this->school_name."<br>";
    }

    function __destruct(){
        echo "<br>This is destruct method";
    }
    
}

$myschool = new school("Smart School");
$myschool->display();
$myschool->display();
$myschool->display();
$myschool->display();
?>