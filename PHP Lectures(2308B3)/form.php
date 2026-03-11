<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="display.php" method="POST">
    <label for="">Name: </label>
    <input type="text" name="name"><br><br>
    <label for="">Age: </label>
    <input type="text" name="age"><br><br>
    <label for="">Email: </label>
    <input type="email" name="email"><br><br>
    <input type="submit" value="Submit" name="btnsubmit">
    </form>

</body>
</html>
<?php
// echo "<pre>";
//  print_r($_SERVER);
//  echo "</pre>";

echo "<h2>View Cookie</h2>";
if(isset($_COOKIE["User"])){
    echo "Cookie is set..<br> User name is: " .$_COOKIE["User"];
}
else{
    echo "Oopss somethin went wrong cookie is not set";
}
setcookie("User", "Urooj Rehman", time() - 86400 *30, "/");

?>
