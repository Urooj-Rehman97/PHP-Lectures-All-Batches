
<?php
     if(isset($_POST["btnsubmit"])){
        $username = $_POST["name"];
        $age = $_POST["age"];
        $email = $_POST["email"];
    
        echo "<h1> Your name is: </h1> $username";
        echo "<h1> Your age is: </h1> $age";
        echo "<h1> Your email address is: </h1> $email";
     }
    ?>