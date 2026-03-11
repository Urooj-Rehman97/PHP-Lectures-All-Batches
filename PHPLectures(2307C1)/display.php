<?php

if(isset($_POST["btnsubmit"])){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $email = $_POST["email"];
    $city = $_POST["city"];
    echo "<h1>Your name is: </h1> $name";
    echo "<h1>Your age is: </h1> $age";
    echo "<h1>Your email is: </h1> $email";
    echo "<h1>Your city is: </h1> $city";
    }

    // echo "<pre>";
    // print_r($_SERVER);
    // echo "</pre>";
    echo "<h3>View Cookie</h3>";
   if(isset($_COOKIE["Username"])){
    echo "Cookie is set..";
   }
   else{
    echo "Opps! something went wrong cookie is not set";
   }
   setcookie("Username", "student", time() - 86400 * 30, "/" );

?>