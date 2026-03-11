<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="image"><br><br>
        <input type="submit" name="submit">
    </form>
</body>
</html>
<?php
if(isset($_FILES['image'])){
// echo "<pre>";
// print_r($_FILES);
// echo "</pre>";

$filename = $_FILES['image']['name'];
$filesize = $_FILES['image']['size'];
$filetype = $_FILES['image']['type'];
$temp_name = $_FILES['image']['tmp_name'];

if(move_uploaded_file($temp_name, "uploaded_images/".$filename)){
    echo "<h2>File successfully uploaded</h2>";
}else{
    echo "<h2>something went wrong file not uploaded</h2>";
}
}
?>