<?php
#functions
#functions without Parameter
echo "<h1>Functions in PHP</h1>";
echo "<h2>Functions without Parameter</h2>";
function even(){
    for($i=0;$i<20;$i++){
        if($i%2==0){
            echo $i.". <br>";
        }
    }
}
$value1=8;
even();
function add(){
    echo "<h2>Addition of two numbers</h2>";
    global $value1;
    $value2=20;
    $add= $value1+$value2;
    echo "The sum of value1 and value2 is: $add";
}
add();

#function with Parameter
function sub($a,$b){
    echo "<h2>Difference of two numbers</h2>";
    $sub=$a-$b;
    echo "The difference of given numbers is: $sub";
}
sub(30,8);
sub(80,45);
function odd($n){
    echo "<h2>Odd numbers</h2>";

    for($i=0;$i<$n;$i++){
        if($i%2!=0){
            echo $i.". <br>";
        }
    }
}
odd(20);
odd(100);

#Functions with Return type
function mul(){
 echo "<h2>Product of two numbers</h2>";
  $n1=10;
  $n2=4;
  $mul = $n1*$n2;
  return($mul);  
}

echo $call=mul();
// echo $call;

function div($x,$y){
    echo "<h2>Division of two numbers</h2>";
     $div = $x/$y;
     return($div);  
   }
   
   echo $call=div(8,4);

#Passing by value
echo "<h2>Passing by value</h2>";
$num = 10;
function first($num){
    $num+=5;
}
$number=$num;
first($number);
echo $number;

#Passing by reference
echo "<h2>Passing by reference</h2>";
$num = 10;
function second(&$num){
    $num+=5;
}
$number=$num;
second($number);
echo $number;

?>