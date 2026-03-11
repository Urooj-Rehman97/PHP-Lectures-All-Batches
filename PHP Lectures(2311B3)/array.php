<?php
#Array
#Indexed Array
echo "<h1>Array</h1>";
echo "<h2>Index Array</h2>";

$students = array("Ukasha","Faizan","Irbaz","Rooshan","Ebad","Junaid","Moazzam");
// echo $students[2];
$students[7]="Asim";
$students[8]="Sheryar";
$stdlength = count($students);

echo "<h3>Index Array with For Loop</h3>";
#Array with For Loop
for($i=0;$i<$stdlength;$i++){
    echo $students[$i]."<br>";
}

#Array with for each loop
echo "<h3>Index Array with Foreach Loop</h3>";

foreach($students as $name){
    echo $name."<br>";
}
// echo "<pre>";
// print_r($students);
// echo "</pre>";

echo "<h2>Associative Array</h2>";

$marks = array(
    "physics"=> 78,
    "Chemistry"=>56,
    "Maths"=>67
);
 
// echo "<pre>";
// print_r($marks);
// echo "</pre>";

// echo $marks["physics"];
foreach($marks as $key=> $value){
    echo $key." ".$value."<br>";
}

#Multidimensional Indexed Array
echo "<h2>Multidimensioanl Indexed Array</h2>";

$students = [
    ["Ali",20,"DISM"],
    ["Usama",24,"DISM"],
    ["Hamza",22,"CPISM"],

    
];

#Multidimesional array with For Loop
echo "<h3>Multidimensional Indexed Array with for loop</h3>";
// echo $students[0][0];
echo "<table border='1' cellspacing='0' cellpadding='10px'>";
for($k=0;$k<3;$k++){
    echo "<tr>";
    for($l=0;$l<3;$l++){
        echo "<td>".$students[$k][$l]."</td>";
    }
   echo "</tr>"; 
}
echo "</table>";

#Multidimesional array with Foreach Loop
echo "<h3>Multidimensional Indexed Array with foreach loop</h3>";
echo "<table border='1' cellspacing='0' cellpadding='10px'>";
echo "<tr>
<th>Name</th>
<th>Age</th>
<th>Semester</th>
</tr>";
foreach($students as $data ){
    echo "<tr>";
    foreach($data as   $value){
          echo "<td>".$value."</td>";
    }
    echo "</tr>";
}
echo "</table>";

#Multuidimensional Associative Array
echo "<h2>Multidimensioanl Associative Array</h2>";


$employees =[
    "Rooshan"=>['id'=>1, 'depart'=>"Admin", "address"=>"Karachi"],
    "Junaid"=>['id'=>2, 'depart'=>"Management", "address"=>"Karachi"],
    "Ebad"=>['id'=>3, 'depart'=>"Marketing", "address"=>"Karachi"],
    "Ukasha"=>['id'=>4, 'depart'=>"HR", "address"=>"Karachi"],
    "Irbaz"=>['id'=>5, 'depart'=>"Marketing", "address"=>"Karachi"],
];

echo "<h3>Multidimensional Indexed Array with foreach loop</h3>";
echo "<table border='1' cellspacing='0' cellpadding='10px'>";
echo "<tr>
<th>Emp_Name</th>
<th>Emp_id</th>
<th>Emp_depart</th>
<th>Emp_Address</th>
</tr>";
foreach($employees as $name=> $info){
    echo "<tr>";
    echo "<td>".$name."</td>";
    foreach($info as $record){
        echo "<td>".$record."</td>"; 
    }
    echo "</tr>";
}
echo "</table>";

#foreach loop with list()
echo "<h3>Multidimesional Array using list() with foreach loop</h3>";
foreach($students as list($name, $age, $address)){
    echo $name." ".$age." ".$address."<br>"; 
}

?>