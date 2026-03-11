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
         <input type="submit" name="submitbtn">
    </form>
</body>
</html>
<?php
if(isset($_FILES['image'])){
// echo "<pre>";
// print_r($_FILES);
// echo "</pre>";

$filename = $_FILES['image']['name'];
$temp_name = $_FILES['image']['tmp_name'];
$file_size = $_FILES['image']['size'];

if(move_uploaded_file($temp_name,"images/".$filename)){
    echo "File uploaded successfully";
}else{
    echo "Sorry file is not uploaded";
}

}
?>