<?php
#switch Case
echo "<h1>Switch case in PHP</h1>";
$age = 12;
switch($age){
    case ($age<18):
        echo "Your age is: ".$age." You are too young<br>";
        break;
    case ($age>=18 && $age<=30):
        echo "Your age is: ".$age." You are eligible<br>";
        break;
    case ($age>30):
        echo "Your age is: ".$age." You are not eligible";
        break;
    default:
        echo "Enter valid value";

}
?>