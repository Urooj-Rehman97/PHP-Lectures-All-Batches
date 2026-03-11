<?php
#Arithmetic Operators
echo "<h1>Arithmetic Operators</h1>";
$firstvalue = 10;
$secondvalue = 5;
$sum = $firstvalue + $secondvalue;
$sub = $firstvalue - $secondvalue;
$mul = $firstvalue * $secondvalue;
$div = $firstvalue / $secondvalue;
$rem = $firstvalue % $secondvalue;
$exp = $firstvalue ** $secondvalue;
echo "The First value is: ".$firstvalue."<br>";
echo "The First value is: ".$secondvalue."<br>";
echo "The sum of given values is :".$sum."<br>";
echo "The subtraction of given values is :".$sub."<br>";
echo "The product of given values is :".$mul."<br>";
echo "The division of given values is :".$div."<br>";
echo "The remainder is :".$rem."<br>";
echo "The exponential is :".$exp."<br>";

#Assignment Operators
echo "<h1>Assignment Operators</h1>";
$firstvalue += $secondvalue;
echo $firstvalue."<br>";

$firstvalue -=6;
echo $firstvalue."<br>";

$firstvalue *=3;
echo $firstvalue."<br>";

$firstvalue/=9;
echo $firstvalue."<br>";

$firstvalue %=2;
echo $firstvalue."<br>";

$firstvalue = 10;
echo ($firstvalue + $secondvalue )*2;

#Logical Operator
echo "<h1>Logical Operators</h1>";
echo "<h2>Logical AND</h2>";

$age = 20;
 if($age>=18 && $age<=24){
    echo "you are eligible";
 }
// if($age>=18 && $age<=24):
//     echo "you are eligible";
// endif;
echo "<h2>Logical OR</h2>";
$age = 30;
if($age>=18 || $age<=24){
    echo "you are eligible";
 }
 echo "<h2>Logical NOT</h2>";
 $age = 20;
 if(!($age<=18)){
    echo "You are Eligible";
 }

 echo "<h2>Logical XOR</h2>";
$age =40;
if($age==40 XOR $age==50){
    echo "You are not eligible";
}

#Comparison/Relational Operators
#if else statement
echo "<h1>Comparison Operators</h1>";

$firstnumber = 10;
$secondnumber = 50;
if($firstnumber == $secondnumber){
    echo $firstnumber. " is equal to ". $secondnumber;
}else {
    echo $firstnumber. " is not equal to ". $secondnumber;

}

#if else if statement
echo "<h1>Display Grade using if else-if statement</h1>";
$per = 40;
if($per>=80 && $per<=100){
    echo "Your percentage is ".$per." A-one Grade";
}else if($per>=70 && $per<=79){
    echo "Your percentage is ".$per." A Grade";

}else if($per>=60 && $per<=69){
    echo "Your percentage is ".$per." B Grade";

}else if($per>=50 && $per<=59){
    echo "Your percentage is ".$per." C Grade";

}else {
    echo "Your percentage is ".$per." you are fail";

}



?>