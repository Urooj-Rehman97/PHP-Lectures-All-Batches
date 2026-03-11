<?php 
include("shared/connection.php");
session_start();
//place_order
if(isset($_POST['place_order'])){
    $id = $_POST['id'];
    $user_id = $_SESSION['user_id'];
    $sql =  "SELECT * FROM products WHERE prod_id = '{$id}'";
    $result = mysqli_query($conn,$sql);
    while($row = mysqli_fetch_assoc($result)){
    // $product = $row['prod_name'];
    $price = $row['prod_price'];
    $date = date("Y-m-d H:i:s");
    $query = "INSERT INTO orders(product, order_price, order_date, order_user_id)VALUES('{$product}','{$price}','{$date}','{$user_id}')";
    $run = mysqli_query($conn,$query);
}

    if($run){
    echo "<script>alert('Your order is place successfully')</script>";
    $_SESSION['shopping_cart'] = [];
    header("Location:index.php");
}else{
    echo "<script>alert('something went wrong')</script>";

}

}
?>