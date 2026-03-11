<?php
#echo & print command
echo "<h1>This is my first lecture</h1>";
print "PHP Lectures<br>";

echo "Urooj Rehman", " Faculty Member<br>";
// print "Urooj Rehman", " Faculty Member";

#Variables in PHP
echo "<h2>Variables in PHP</h2>";
$first="PHP is a Server side Scripting Language";
echo $first;

#DataType
echo "<h2>Datatypes in PHP</h2>";
#int type
$num = 45;        
echo "The value of num is: ".$num."<br>";

#float type
$number = 23.9;
echo "The value of number is: ".$number."<br>";

#string type
$name = "Urooj Rehman";
echo "Name: ".$name."<br>";

#Boolean
$boolean = false;
echo $boolean."<br>";

#Null type
$blank = null;
echo $blank."<br>";

#array
$array = Array("first", "Second", "Third");
echo $array[0]."<br>";

echo "<h2>Var_dump</h2>";
var_dump($num);
echo "<br>";
var_dump($number);
echo "<br>";
var_dump($name);
echo "<br>";
var_dump($boolean);
echo "<br>";
var_dump($blank);
?>