<?php
#Functions
#functions without Parameter
echo "<h1>Functions</h1>";
function calculation(){
    echo "<h2>Functions without Parameter</h2>";
    $firstvalue = 10;
    $y = 4;
    $sum = $firstvalue + $y;
    $sub = $firstvalue - $y;
    $mul = $firstvalue * $y;
    $div = $firstvalue / $y;

    echo "First Value is: ".$firstvalue."<br>";
    echo "Second Value is: ".$y."<br>";
    echo "Sum of first and second value is: ".$sum."<br>";
    echo "Subtraction of first and second value is: ".$sub."<br>";
    echo "Product of first and second value is: ".$mul."<br>";
    echo "Division of first and second value is: ".$div."<br>";
}

calculation();
echo "<h1>PHP - Hypertext Preprocessor</h1>";
echo "20 " . "Sessions<br>";
echo "5th course", " 2nd Semester<br>";
#print "5th course", " 2nd Semester";

$name = "Urooj Rehman";
echo "Name: ". $name;
calculation();

#functions with Parameter
function cal($x,$y){
    echo "<h2>Functions with Parameter</h2>";
   
    $sum = $x + $y;
    $sub = $x - $y;
    $mul = $x * $y;
    $div = $x / $y;

    echo "First Value is: ".$x."<br>";
    echo "Second Value is: ".$y."<br>";
    echo "Sum of first and second value is: ".$sum."<br>";
    echo "Subtraction of first and second value is: ".$sub."<br>";
    echo "Product of first and second value is: ".$mul."<br>";
    echo "Division of first and second value is: ".$div."<br>";
}
cal(50,10);
cal(45,7);
?>