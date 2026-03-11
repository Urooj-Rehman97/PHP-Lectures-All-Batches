<?php
#single dimension Array
#Index Array
#Index array using for loop
echo "<h1>Index Array</h1>";
echo "<h2>Index Array with for loop</h2>";
$colors = Array("black","red","blue","white");
echo $colors[1]."<br>";
echo "<h2>Display array using for Loop</h2>";
for($i=0;$i<=4;$i++){
    echo $colors[$i]."<br>";
}

echo "<pre>";
print_r($colors);
echo "</pre>";

#index Array using foreach loop
echo "<h2>Index Array with foreach loop</h2>";
$fruits = Array("Mango","Pine apple","Apple", "Kiwi","Orange");
foreach($fruits as $value){
    echo $value . "<br>";
}

#Associative Array
echo "<h1>Associative Array</h1>";
$age = [
    "Hamza"=> 20,
    "Ali" => 19,
    "Asjad" => 20
];
echo $age["Ali"]."<br>";
echo $age["Hamza"];
echo "<h2>Associative Array with for loop</h2>";
for($i=0;$i<3;$i++){
    echo $age[$i]."<br>";
}
echo "<h2>Associative Array with foreach loop</h2>";
foreach($age as $name => $values){
    echo $name.": ".$values."<br>";
}

#Multidimensional Index Array
echo "<h1>Multidimensional Index Array</h1>";
$emp = [
    [1,"Meraj","Admin Officer",50000],
    [2,"Faran","Manager",80000],
    [3,"Ebad","Designer",60000],
    [4,"Talha","Driver",5000],
];
echo $emp[0][1];

#Multidimensional Index Array

echo "<h2>Multidimensional Index Array with for loop</h2>";
echo "<table border='1px' cellpadding='5px' cellspacing='0'>
<tr>
<th>Emp_Id</th>
<th>Emp_Name</th>
<th>Designation</th>
<th>Salary</th>
</tr>
";
for($i=0;$i<4;$i++){
    echo "<tr>";
    for($j=0;$j<4;$j++){
        echo "<td>".$emp[$i][$j]. "</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<h2>Multidimensional Index Array with foreach loop</h2>";
echo "<table border='1px' cellpadding='5px' cellspacing='0'>
<tr>
<th>Emp_Id</th>
<th>Emp_Name</th>
<th>Designation</th>
<th>Salary</th>
</tr>
";
foreach($emp as $data){
    echo "<tr>";
    foreach($data as $values){
       echo "<td>".$values."</td>" ;
    }
     echo "</tr>";
}
echo "</table>";

echo "<h1>Multidimensional Associative Array</h1>";
echo "<h2>Associative Array with foreach loop</h2>";

$marks = [
    "Ayesha" =>[
        "PJS" => 80,
        "MySQL" => 90,
        "PHP" => 80,
    ],
    "Arisha" =>[
        "PJS" => 80,
        "MySQL" => 90,
        "PHP" => 80,
    ],
    "Marium" =>[
        "PJS" => 80,
        "MySQL" => 90,
        "PHP" => 80,
    ],
    "Aena" =>[
        "PJS" => 80,
        "MySQL" => 90,
        "PHP" => 80,
    ]
    ];
     echo "<table border='1px', cellpadding = '5px', cellspacing='0px'> 
     <tr>
     <th>Students Name</th>
     <th>PJS</th>
     <th>MySQL</th>
     <th>PHP</th>
     </tr>";
     
    foreach($marks as $keyname => $result){
        echo "<tr>";
        echo "<td>".$keyname."</td>";
        foreach($result as $mark){
    
            echo "<td>".$mark . "</td> ";
        }
        echo "</tr>";
    }
    echo "</table>";

    #Foreach Loop with list() Method
     echo "<h2>Foreach Loop with list() Method</h2>";
    //  $array = [
    //     [121, "Hamza", "2307C1"],
    //     [122, "Zaif", "2307C1"],
    //  ];

    //  echo "<table border='1', cellpadding='5px', cellspacing='0px'>";
    //  foreach($array as list($id,$name,$batch)){
    //     echo "<tr><td>".$id."</td><td>".$name."</td><td>".$batch."</td></tr>";
    //  }
    //  echo "</table>";

     $students =[
        "Bilal" =>[121,"DISM","2308B3"],
        "Aley Raza" =>[122,"DISM","2308B3"],
        "Faisal" =>[123,"DISM","2311B3"],
        "Minahil" =>[124,"DISM","2308B3"],
     ];

     echo "<table border='1', cellspacing='0px' cellpadding='5px'>
     <tr>
     <th>Student Name</th>
     <th>Std_Id</th>
     <th>Semester</th>
     <th>Batch_Code</th>
     </tr>
     ";
     foreach($students as $name => list($id,$semester,$batch)){
        echo "<tr><td>".$name."</td><td>".$id."</td><td>".$semester."</td><td>".$batch."</tr>";
     }
     echo "</table>";
?>