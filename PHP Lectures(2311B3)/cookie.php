<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" placeholder="User Name" name="name" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <a href="form.php">click here</a>
</body>

<?php
if(isset($_POST['submit'])){
    $username = $_POST['name'];
    setcookie('user',$username, time()+60*60*24);
    echo $_COOKIE['user'];
}
?>
</html>