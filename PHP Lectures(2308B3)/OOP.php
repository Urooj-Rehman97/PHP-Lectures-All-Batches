<?php
echo "<h1>OOP Concept in PHP</h1>";
echo "<h2>Class and Object in PHP</h2>";
//CLass
class calculation{
    //Properties
    public $a;
    public $b;
    public $c;

    //Methods

    function sum(){
        $this->c = $this->a + $this->b;
        return $this->c;
    }

    function sub(){
        $this->c = $this->a - $this->b;
        return $this->c;
    }

    function mul(){
        $this->c = $this->a * $this->b;
        return $this->c;
    }

    function div(){
        $this->c = $this->a / $this->b;
        return $this->c;
    }
}

//Objects

$object1 = new calculation();

$object1->a = 20;
$object1->b = 10;
echo "The sum of a and b in object1 is: ".$object1->sum()."<br>";
echo "The sub of a and b in object1 is: ".$object1->sub()."<br>";


$object2 = new calculation();
$object2->a = 40;
$object2->b = 2;

echo "The product of a and b in object2 is: ".$object2->mul()."<br>";
echo "The product of a and b in object1 is: ".$object1->mul()."<br>";

echo "<h2>Class with Constructor function</h2>";
//Class with constructor function

class marks{
    public $php;
    public $mysql;
    public $laravel;
    public $total;

//Constructor function

public function __construct($mark1,$mark2,$mark3) {
    $this->php = $mark1;
    $this->mysql = $mark2;
    $this->laravel = $mark3;
} 

//Methods

function obt(){
    $this->total = $this->php + $this->mysql + $this->laravel;
    return $this->total;
}

}

// objects for marks class

$result1 = new marks(67,89,80);
echo "Total Marks according to result1: ".$result1->obt()."<br>";


?>

