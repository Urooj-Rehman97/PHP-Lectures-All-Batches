<?php 
if(isset($_REQUEST['submit_btn'])){
    $name = $_REQUEST['username'];
    $email = $_REQUEST['email'];
    $password = $_REQUEST['password'];
    echo "Name: ".$name."<br>";
    echo "Email: ".$email;
    // header("Location: basic.php");
}
?>