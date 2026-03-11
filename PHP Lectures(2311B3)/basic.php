<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="logout.php">LogOut</a>
</body>
</html>
<?php
echo "<h1>PHP - Hypertext Preprocessor</h1>";
echo "20 " . "Sessions<br>";
echo "5th course", " 2nd Semester<br>";
#print "5th course", " 2nd Semester";

$name = "Urooj Rehman";
echo "Name: ". $name;

//Datatypes in PHP.
//Integer
echo "<h1>Datatypes in PHP</h1>";
$num = 20;
echo $num."<br>";
var_dump($num);
#float
$num1 = 34.9;
echo "<br>". $num1."<br>";
var_dump($num1);

#string
$str = "Hello World";
echo "<br>".$str."<br>";
var_dump($str);

#boolean
$boolean = true;
echo "<br>".$boolean."<br>";
var_dump($boolean);

#null

$a = null;
echo "<br>".$a."<br>";
var_dump($a);

#array
$ary = array(23,"abc", 56.8,"xyz");
echo "<br>".$ary[0]."<br><br>";

echo "<pre>";
print_r($ary);
echo "</pre>";

?>