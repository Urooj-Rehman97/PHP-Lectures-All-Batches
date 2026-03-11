<?php
#Array
#Index array

echo "<h1>Index Array</h1>";
$array = [12,34,56,89,9,89,45];
echo $array[0]."<br>";

echo "<pre>";
print_r($array);
echo "</pre>";

echo "<h2>Index Array with for Loop</h2>";

for($i=0;$i<5;$i++){
     echo $array[$i]."<br>";
}

echo "<h2>Index array with Foreach Loop</h2>";

foreach($array as $value){
    echo $value."<br>";
}

#Associative Array
echo "<h1>Associative Array</h1>";

$student = [
    "id" => 1234,
    "name" => "abcd",
    "age" => 24
];

echo $student["name"];

echo "<h2>Associative array with Foreach Loop</h2>";

foreach($student as $key => $data){
    echo  $key.": ".$data."<br>";
}

echo "<h2>Multidimensional Index Array</h2>";
 
$emp = [
    [1234,"Asjad","Manager", 50000],
    [1235,"Ahmed","Manager", 50000],
    [1236,"Bilal","Manager", 50000],
    [1237,"Hanzala","Manager", 50000],
    [1238,"Hashir","Manager", 50000],
];

echo "<table border='1', cellspacing='0px', cellpadding='5px'>
<tr>
<th>Emp_Id</th>
<th>Name</th>
<th>Designation</th>
<th>Salary</th>
</tr>
";
for($k=0;$k<5;$k++){
    echo "<tr>";
    for($l=0;$l<4;$l++){
        echo "<td>".$emp[$k][$l]."</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<h2>Multidimensional Index Array using Foreach Loop</h2>";

echo "<table border='1', cellspacing='0px', cellpadding='5px'>
<tr>
<th>Emp_Id</th>
<th>Name</th>
<th>Designation</th>
<th>Salary</th>
</tr>
";
foreach($emp as $info){
    echo "<tr>";
    foreach($info as $values){
       echo "<td>".$values."</td>";  
    }
    echo "</tr>";
}
echo "</table>";

echo "<h2>Multidimensional Associative Array</h2>";

$employees=[
    "Faisal" =>["id"=>1234, "department" => "Admin", "Salary"=> 40000],
    "Irbaz" =>["id"=>1235, "department" => "Academics", "Salary"=> 40000],
    "Junaid" =>["id"=>1236, "department" => "Admin", "Salary"=> 40000],
    "Ukasha" =>["id"=>1237, "department" => "HR", "Salary"=> 40000],
    "Ebad" =>["id"=>1238, "department" => "Management", "Salary"=> 40000],
];

echo "<table border='1', cellspacing='0px', cellpadding='5px'>
<tr>
<th>Emp_Name</th>
<th>Emp_Id</th>
<th>Department</th>
<th>Salary</th>
</tr>";
foreach($employees as $name => $records){
    echo "<tr>";
    echo "<td>".$name."</td>";
    foreach($records as $personal){
        echo "<td>".$personal."</td>";
    }
    echo "</tr>";
}
echo "</table>";

#foreach Loop with List Method
 $info = [
    [23, 45],
    [23, 67],
    [23, 89],
 ];
 foreach($info as list($val1, $val2)){
    echo $val1." ".$val2."<br><br>";
 }

$records = [
    "Emp1" => [123,"abc",700000],
    "Emp2" => [123,"abc",700000],
    "Emp3" => [123,"abc",700000],
    "Emp4" => [123,"abc",700000],
];
echo "<table border = '1', cellspacing = '0px', cellpadding='5px'>";
foreach($records as $keys => list($a, $b, $c)){
    echo "<tr><td>".$keys."</td><td>".$a."</td><td>".$b."</td><td>".$c."</tr>";
}
echo "</table>";