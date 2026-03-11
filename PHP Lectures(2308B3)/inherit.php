<?php
class employees{
    public $employee_name;
    public $employee_age;
    public $employee_salary;

    function __construct($n,$a,$s){
        $this->employee_name = $n;
        $this->employee_age = $a;
        $this->employee_salary =$s;
    }

    function info(){
        echo "<h2>Employee Details</h2>";
        echo "Employee Name: ".$this->employee_name."<br>";
        echo "Employee Age: ".$this->employee_age."<br>";
        echo "Employee Salary: ".$this->employee_salary."<br>";
    }
}


class manager extends employees{

};

$emp = new manager("Hamza",20,50000);
$emp->info();
?>