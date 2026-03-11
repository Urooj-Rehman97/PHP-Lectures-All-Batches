<?php
#ternary Operators

echo "<h2>Ternary Operators</h2>";
$num = 5;
$result = ($num<=10)?"Value is Greater":"Value is Smaller";
echo $result;

#Loops
echo "<h1>Loops</h1>";
#While Loop
echo "<h2>While Loop</h2>";

$value = 1;
While($value<=10){
    echo $value.") Hello World<br>";
    $value++;
}

#DO-While Loop
echo "<h2>Do-While Loop</h2>";
$a = 10;

do{
    echo "PHP-HyperText Preprocessor<br>";
    $a--;
}while($a>=1);

#For Loop
echo "<h2>For Loop</h2>";

for($i=0; $i<=10; $i++){
    if($i == 3){
        echo "Three<br>";
        // continue;
        // break;
        goto abc;
    }
    echo $i . "<br>";
}

#String Operator
echo "<h2>String Operator</h2>";

$name = "Urooj";
// $fullName = $name." Rehman";
// echo $fullName;
echo $name."<br>";
$name .=" Rehman";
echo $name."<br>";
$name .=" I'm a faculty member";
echo $name;

abc:
echo "Hello World<br>";
echo "Hello World<br>";
echo "Hello World<br>";
echo "Hello World<br>";
echo "Hello World<br>";
?>