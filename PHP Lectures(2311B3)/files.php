<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method ="post" enctype="multipart/form-data">
        <input type="file" name="image"><br><br>
        <input type="submit" value="Upload">
    </form>
</body>
</html>

<?php
if(isset($_FILES['image'])){
    // echo "<pre>";
    // print_r($_FILES['image']);
    // echo "</pre>";
    // echo $_FILES['image']['tmp_name'];
    $temp_name = $_FILES['image']['tmp_name'];
    $file_name = $_FILES['image']['name'];
    $file_size = $_FILES['image']['size'];
    if(move_uploaded_file($temp_name, "uploaded_files/".$file_name)){
        echo "<script>alert('File Uploaded Successfully')</script>";
    }else{
        echo "<script>alert('Something went wrong file is not uploaded')</script>";
    }

}
?>