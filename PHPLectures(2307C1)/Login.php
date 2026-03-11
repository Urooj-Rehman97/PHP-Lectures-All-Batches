<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        <label for="">Username: </label>
        <input type="text" name="username"><br><br>
        <label for="">Password: </label>
        <input type="password" name= "password"><br><br>
        <input type="submit" value="Login" name="loginbtn">
    </form>
</body>

<?php
session_start();

if(isset($_REQUEST['loginbtn'])){
    if($_REQUEST['username']== "urooj" && $_REQUEST['password']=="urooj111"){
        $_SESSION['username'] = $_REQUEST['username'];
        header("Location:index.php");
    }else{
         echo "Your Username or password is incorrect";
    }
}
?>
</html>