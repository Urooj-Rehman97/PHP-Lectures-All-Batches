<?php
#While loop
echo "<h1>Loops in PHP</h1>";
echo "<h2>While Loop</h2>";
$i=0;
while($i<=10){
    echo $i.") PHP Learning<br>";
    $i++;
}

#Do_While Loop
echo "<h2>While Loop</h2>";
$j=10;
do{
    echo "Hello World<br>";
    $j--;
}while($j>0);

#for Loop

echo "<h2>For Loop</h2>";
for($k=0;$k<=20;$k++){
    echo $k.". Programming<br>";
}

#break and continue statement
echo "<h2>Break and Continue Statement</h2>";
for($num=0; $num<=10; $num++){
    if($num==5){
        echo $num.". five<br>";
        break;
    }
    echo $num."<br>";
}

echo "<h2>GOTO Statement</h2>";
for($num=0; $num<=10; $num++){
    if($num==5){
        echo $num.". five<br>";
        GOTO abc;
    }
    echo $num."<br>";
}


abc:
echo "This is GOTO Statement";

#nested Loop

echo "<h2>Nested Loop</h2>";
for($number=1;$number<=5;$number++){
    for($n=1;$n<=5;$n++){
        if($n>=$number){
            echo $n." ";
        }else{
            echo "&nbsp;&nbsp;&nbsp;";
        }
    }
    echo "<br>";
}

?>