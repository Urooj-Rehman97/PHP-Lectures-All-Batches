<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <input type="text" name="name" id=""><br><br>
    <input type="email" name="email" id=""><br><br>
    <select name="subject" id="">
        <option value="" selected>Select Subject</option>
        <option value="Complain">Complain</option>
        <option value="Review">Review</option>
        <option value="Help">Help</option>
    </select><br><br>
    <textarea name="message" id="" cols="30" rows="10"></textarea><br><br>
    <input type="submit" value="send" name="sendbtn">
    </form>

    <?php
 if(isset($_POST['sendbtn'])){

    //send email to admin
    $to = "urooj_rehman@aptechnorth.edu.pk";
    $name = $_POST['name'];
    $sender = "FROM:'{$_POST['email']}'";
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    //recieve email from admin
    $to1 = $_POST['email'];
    $name1 = $_POST['name'];
    $sender1 = "FROM:urooj_rehman@aptechnorth.edu.pk";
    $subject1 = "Dear".$_POST['name'];
    $message1 = "Acknowledge";
    ini_set(mail($to1, $subject1, $message1,$sender1));

    $send= ini_set(mail($to,$subject,$message,$sender));
    if($send){
        echo "Email send successfully";
    }else{
        echo "Something went wrong email is not sending";
    }
 }

    ?>
</body>
</html>