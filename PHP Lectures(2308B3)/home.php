<?php
session_start();
if($_SESSION["username"]){
    echo "<h2>Welcome </h2>";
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
    <input type="submit" value="Logout" name="btn">
</body>
</html>
<?php
if(isset($_REQUEST['btn'])){
    session_destroy();
    header("Location:login.php");
}
?>