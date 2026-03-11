<?php
session_start();
if(isset($_SESSION['username'])){
    echo "Welcome ". $_SESSION['username'];
}else{
    header("Location:form.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        <input type="submit" value="Logout" name=Logout>
    </form>
</body>
</html>
<?php
if(isset($_REQUEST['Logout'])){
    session_destroy();
    header("Location:login.php");
}
?>