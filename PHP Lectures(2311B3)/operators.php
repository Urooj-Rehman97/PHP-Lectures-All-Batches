<?php 
#Operators
#Arithmetic Operators

echo "<h1>Operators</h1>";
echo"<h2>Arithmetic Operators</h2>";

$num1 = 20;
$num2 = 4;
$add = $num1 + $num2;
$sub = $num1 - $num2;
$mul = $num1 * $num2;
$div = $num1 / $num2;
$rem = $num1 % $num2;
$exp = $num1 ** $num2;

echo "The value of num1 is: ".$num1."<br>";
echo "The value of num2 is: ".$num2."<br>";
echo "Addition of num1 and num2 is: ".$add."<br>";
echo "Subtraction of num1 and num2 is: ".$sub."<br>";
echo "Multiplication of num1 and num2 is: ".$mul."<br>";
echo "Division of num1 and num2 is: ".$div."<br>";
echo "Remainder of num1 and num2 is: ".$rem."<br>";
echo "Exponential of num1 and num2 is: ".$exp."<br>";

#Comparison or Relational Operator
echo "<h2>Comparisan or Relational Operators</h2>";
$value1 = 45;
$value2 = 34.9;
if($value1 < $value2){
    echo "Value1 is greater than Value2<br>";
}else{
    echo "Value1 is not greater than Value2<br>";
}

if($value1 == $value2){
    echo "Value1 is equals to Value2";
}else{
    echo "Value1 is not equals to Value2";
}

#Assignment Operators
echo "<h2>Assignment Operators</h2>";
$number = 8;
echo "The value of variable number is: ".$number."<br>";

$number+= 5;
echo "Now the value of variable number is: ".$number."<br>";

$number-= 7;
echo "Now the value of variable number is: ".$number."<br>";

$number*=2;
echo "Now the value of variable number is: ".$number."<br>";

$number/=3;
echo "Now the value of variable number is: ".$number."<br>";

$number%=2;
echo "Now the value of variable number is: ".$number."<br>";

#Logical Operators

#AND Operator

echo "<h2>Logical Operators</h2>";
echo "<h3>AND Operator</h3>";

$age = 35;
if($age>=18 AND $age<=30){
    echo "Yes you're eligible";
}else{
    echo "Sorry! You're not eligible";
}

echo "<h3>OR Operator</h3>";

$name = "Urooj Rehman";
if($name == "Urooj Rehman" || $name=="urooj rehman"){
    echo $name;
}else{
    echo "Invalid Name";
}

echo "<h3>NOT Operator</h3>";
$per = 78;
if(!($per>=70)){
    echo "A-One Grade";
}

echo "<h3>XOR Operator</h3>";
if($age>=18 XOR $age<=30){
    echo "Yes you're eligible";
}else{
    echo "Sorry! You're not eligible";
}
?>