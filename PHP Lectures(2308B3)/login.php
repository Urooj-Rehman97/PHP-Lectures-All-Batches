<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <input type="text" placeholder ="User name" name="username"><br><br>
        <input type="password" placeholder ="Password" name="password"><br><br>
        <input type="submit" value ="Login" name="Loginbtn">
    </form>
</body>
</html>
<?php
session_start();
if(isset($_POST['Loginbtn'])){
    if($_POST['username'] == "Urooj" && $_POST['password']== "12345"){
        $_SESSION['username'] = $_POST['username'];
        header("Location:main.php");
    }else{
        echo "Incorrect Username and Password";
    }
}
?>