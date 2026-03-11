<?php
echo "<h1>Loops</h1>";

#While Loop
echo "<h2>While Loop</h2>";
$i=0;
 while($i<=10){
    echo $i.") PHP- Hypertext Preprocessor<br>";
    $i++;
 }

 #Do-while Loop
 echo "<h2>While Loop</h2>";
 $j=10;
 do{
    echo $j."<br>";
    $j--;
 }while($j>=0);

 #For Loop
 echo "<h2>For Loop</h2>";
 for($k=0; $k<=10; $k++){
    echo "For Loop<br>";
 }

 #break statement, continue statement, goto statement
 echo "<h2>Break/Continue Statement</h2>";

 for($l=0; $l<=10; $l++){
   if($l==3){
      echo $l . ") Three<br>";
      continue;
   }
   echo $l."<br>";
 }

 echo "<h2>GOTO Statement</h2>";

 for($l=0; $l<=10; $l++){
   if($l==3){
      echo $l . ") Three<br>";
      GOTO abc;
   }
   echo $l."<br>";
 }

 abc:
 echo "Here is GOTO statement Label";

 echo "<h2>Pattern using nested Loop</h2>";

 #nested Loop
 for($num=1; $num<=5; $num++){
   for($a=5;$a>=$num; $a--){
      echo $a." "; 
   }
   echo "<br>";
 }

 
?>