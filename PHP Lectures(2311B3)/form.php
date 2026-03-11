
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    echo "View Cookie: ".$_COOKIE['user'];
    ?>
    <form action="formhandling.php" method="post">
        <input type="text" placeholder="Enter your name" name="username"><br><br>
        <input type="email" placeholder="Enter your Email" name="email"><br><br>
        <input type="password" placeholder="Enter your password" name="password"><br><br>
        <input type="submit" value="Submit" name="submit_btn">
    </form>
</body>
</html>