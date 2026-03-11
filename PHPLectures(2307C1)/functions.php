<?php
#functions without parameter

function marks(){
    echo "<h1>Functions</h1>";
    echo "<h2>Functions Without Parameter</h2>";
    echo "<h3>Marksheet</h3>";
    $eng = 45;
    $math = 67;
    $urdu = 70;
    $obt = $eng + $math + $urdu;
    echo "English: ". $eng."<br>";
    echo "Maths: ". $math. "<br>";
    echo "urdu: ". $urdu. "<br>";
    echo "Total: ". $obt. "<br>";
}
marks();
 #Functions with Parameters

function result($comp, $chem, $phy){
    echo "<h2>Functions With Parameter</h2>";
    echo "<h3>Marksheet</h3>"; 
    $sum = $comp + $chem + $phy;
    echo "Computer: ". $comp."<br>";
    echo "Chemistry: ". $chem. "<br>";
    echo "Physics: ". $phy. "<br>";
    echo "Total: ". $sum. "<br>";
}

result(45,67,78);
result(89,87,90);
marks();

#Functions with return type
function calculation(){
    echo "<h2>Functions With Return_Type Without Parameter</h2>";
    echo "<h3>Marksheet</h3>"; 
    $Git = 67;
    $MySQL = 89;
    $Php = 50;
    $total = $Git + $MySQL + $Php;
    // echo "Git & Github: ". $Git."<br>";
    // echo "MySQL: ". $MySQL. "<br>";
    // echo "PHP: ". $Php. "<br>";
    // echo "Total: ". $total. "<br>";
    return $total;

}
$display = calculation();
echo $display;

function cal($xml, $PJS, $Laravel){
    echo "<h2>Functions With Return_Type With Parameter</h2>";
    echo "<h3>Marksheet</h3>";  
    echo "XML & JSON: ". $xml."<br>";
    echo "Programming with JavaScript: ". $PJS. "<br>";
    echo "Laravel: ". $Laravel. "<br>";
    $ans = $xml+ $PJS + $Laravel;
    // echo "Total: ". $ans. "<br>";
    return $ans;
}

$z = cal(56,90,56);
echo $z;

echo cal(34,78,65);

#Function with argument By Value or By Reference
echo "<h2>Passing Arguments By Value</h2>";

function first($num){
    $num+=5;
}
$number = 10;
first($number);
echo $number;

echo "<h2>Passing Arguments By Reference</h2>";

function second(&$num){
    $num+=5;
}
second($number);
echo $number;

#Recursive Function
$e = 7;                              #Global Variable
echo "<h2>Local & Global Variables</h2>";
function demo(){
    $d = 10;                        #Local Variables
    Global $e;
    $add =$d+$e;
    echo "The sum of Given Numbers is: ".$add; 

}
demo();

?>