<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

#Basics
echo "<h1>PHP Basics</h1>";
echo "<h1>Hello World</h1>";
echo "PHP"." Lectures<br>";
echo "PHP is a server side scripting Language<br>","PHP ia an Object Oriented Programming";
#print "PHP is a server side scripting Language<br>";

#Variables in PHP
echo "<h1>Variables in PHP</h1>";
#string Type
$a="first variable";
echo "the value of a is String: ".$a."<br>";
var_dump($a);

#Int type
$num = 234;
echo "<br>";
var_dump($num);

#float type
$num2=23.8;
echo "<br>";
var_dump($num2);

#Null type
$blank=null;
echo "<br>";
var_dump($blank);

#boolean type
$boolean=false;
echo "<br>";
echo $boolean;
echo "<br>";
var_dump($boolean);
 
#array type
$arr=Array("PHP",234,"Hello");
echo "<br>".$arr[0];
echo "<br>";
var_dump($arr);

#Constant variable
define("value",35);
// define("value","Hello");
Const value2 = 45;
echo "<br>";

?>
</body>
</html>