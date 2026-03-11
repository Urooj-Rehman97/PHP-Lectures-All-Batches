<?php
echo "<h1>Seitch Case</h1>";
$age = 25;
switch($age){
    case ($age<18):
        echo "Sorry you're not eligible";
        break;
    case ($age>=18 && $age<=35):
        echo "You are eligible";
        break;
    case ($age>35):
        echo "You are too old";
        break;
}
?>