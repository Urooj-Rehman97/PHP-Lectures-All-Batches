<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method=post>
        <input type="email" placeholder="Enter your Email" name="useremail"><br><br>
        <input type="password" placeholder="Enter your Password" name="userpassword"><br><br>
        <input type="submit" value="Login" name="loginbtn">
    </form>
</body>
<?php
// echo "<pre>";
// print_r($_SERVER);
// echo "</pre>";

session_start();
if(isset($_POST['loginbtn'])){
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];
    $_SESSION['email'] = $email;
    $_SESSION['password'] = $password;
    if($_SESSION['email'] == "urooj@gmail.com" && $_SESSION['password'] == 123){
        echo "<script>alert('Login Successfully')</script>";
        header("Location: basic.php");
    }else{
        echo "<script>alert('Invalid email or password')</script>";
    }
}
?>
</html>