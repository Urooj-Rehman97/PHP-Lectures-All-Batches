<?php
#Operators
#Arithmetic Operators
echo "<h1>Operators</h1>";
echo "<h2>Arithmetic Operators</h2>";
$a = 23;
$b = 10;
$sum = $a+$b;
$sub = $a-$b;
$mul = $a*$b;
$div = $a/$b;
$rem = $a%$b;
$exp = $a**$b;

echo "The value of a is: ".$a."<br>";
echo "The value of b is: ".$b."<br>";
echo "The sum of a and b is: ".$sum."<br>";
echo "The sub of a and b is: ".$sub."<br>";
echo "The product of a and b is: ".$mul."<br>";
echo "The division of a and b is: ".$div."<br>";
echo "The remainder of a and b is: ".$rem."<br>";
echo "The Exponential of given values is: ".$exp."<br>";

#Comparison & Relational Operators 
#if else statement
echo "<h2>Comparison & Relational Operators</h2>";
$first = 23;
$second = 10;
if($first < $second){
    echo "First value is less than second value <br>";
}else{
    echo "First value is greater than second value<br>";
}

$value1 = 45;
$value2 = "45";
if($value1 === $value2){
    echo "Both values are strickly equals";
}else {
    echo "both values are not strick equals";
}

#Assignment Operators

echo "<h2>Assignment Operators</h2>";
$num = 18;
$num2 = 10;

echo "The original value of variable num is: ".$num."<br>";
echo "The original value of variable num2 is: ".$num2."<br>";

$num +=$num2;
echo "The value of num is: ".$num."<br>";
$num -=20;
echo "The value of num is: ".$num."<br>";
$num *=4;
echo "The value of num is: ".$num."<br>";
$num /=8;
echo "The value of num is: ".$num."<br>";
$num %=3;
echo "The value of num is: ".$num."<br>";

#Logical Operators
#If else-if statement
echo "<h2>Logical Operators</h2>";
echo "<h3>Logical AND</h3>";
#AND Operator
$per = 90;
if($per>=80 && $per<=100){
    echo "Your percentage is: ".$per." A-one Grade";
}
else if($per>=70 && $per<=79){
    echo "Your percentage is: ".$per." A Grade";
}
else if($per>=60 && $per<=69){
    echo "Your percentage is: ".$per." B Grade";
}
else if($per>=50 && $per<=59){
    echo "Your percentage is: ".$per." C Grade";
}
else if ($per>=40 && $per<=49){
    echo "Your percentage is: ".$per." D Grade";
}
else{
    echo "Your percentage is: ".$per." you are fail";

}
#OR Operator
echo "<h3>Logical OR</h3>";

$age = 29;

if($age==18 || $age==30){
    echo "You are eligible";
}
else {
    echo "You are not eligible";
}

#XOR Operator
echo "<h3>Logical XOR</h3>";

$age = 29;

if($age>=18 XOR $age==30){
    echo "You are eligible";
}
else {
    echo "You are not eligible";
}

#NOT Operator
echo "<h3>Logical NOT</h3>";

$age = 29;

if(!($age<=18)){
    echo "You are eligible";
}
else {
    echo "You are not eligible";
}


?>

