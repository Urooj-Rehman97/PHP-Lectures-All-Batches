<?php include("shared/nav.php");
include("shared/connection.php");
//removing
if(isset($_POST['remove'])){
    foreach($_SESSION['shopping_cart'] as $value){
        if($value['id']=== $_POST['id']){
            $key=$value['name'];
            unset($_SESSION['shopping_cart'][$key]);
            echo "<script>alert('Item removed')</script>";
            if(!isset($_SESSION['shopping_cart'])){
                unset($_SESSION['shopping_cart']);
                break;
            }
        }
    }
}

//add
if(isset($_POST['add_quantity'])){
    foreach($_SESSION['shopping_cart'] as &$value){
        if($value['id'] === $_POST['id']){
        $value['quantity'] +=1;
        break;
    }
    }
}

//sub
if(isset($_POST['sub_quantity'])){
    foreach($_SESSION['shopping_cart'] as &$value){
        if($value['quantity']>1){
        if($value['id'] === $_POST['id']){
            $value['quantity'] -=1;
            break;
        }
    }
    if($value['quantity'] ==1){
        if($value['id'] === $_POST['id']){
            $key=$value['name'];
            unset($_SESSION['shopping_cart'][$key]);
            echo "<script>alert('Item removed')</script>";
            if(empty($_SESSION['shopping_cart'])){
                unset($_SESSION['shopping_cart']);
                break;
            }
        }
    }
    }
    
}



    


?>
      <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Add to Cart</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->

      <?php 
            if(isset($_SESSION['shopping_cart'])){
                $totalprice = 0;
            ?>
      <table class="table mt-4 fs-5">
        <thead>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Add Quantity</th>
            <th>Product Quantity</th>
            <th>Product Unit Price</th>
            <th>Total Items Amount</th>
            <th>Remove Item</th>
        </thead>
        <tbody>
            <?php 
            foreach($_SESSION['shopping_cart'] as $product){
            ?>
            <tr>
                <td><img src="<?php echo $product['image'];?>" width="150px" height="150px"></td>
                <td class="fs-4">
                <?php echo $product['name']?>
                </td>
                <td class="fs-4">
                    <form action="" method="POST">
                        <input type="hidden" name="id" value="<?php echo $product['id']?>">
                        <button class="btn btn-dark" type="submit" name="add_quantity">+</button>
                        <button class="btn btn-dark" type="submit" name="sub_quantity">-</button>
                    </form>
                </td>
                <td class="fs-4">
                <?php echo $product['quantity']?>
                </td>
                <td class="fs-4">
                <?php echo "Rs".$product['price']."/-"?>
                </td>

                <td class="fs-4">
                <?php echo "Rs".$product['price']*$product['quantity']."/-"?>
                </td>
                <td>
                    <form action="" method="post">
                        <input type="hidden" name="id" value="<?php echo $product['id'];?>">
                        <button class="btn btn-dark fw-bold fs-5" type="submit" name="remove">Remove Item</button>
                    </form>
                </td>
                
            </tr>

            <!-- total price -->
             <div class="container m-auto text-center">
                <tr>
                    <td class="mt-5  m-5">
                        <?php 
                        $totalprice = $totalprice+($product['price']*$product['quantity']);
                     } //Loop ended
                        ?>
                        <h5 class="mt-3 fs-5">Total Amount: <?php echo "Rs".$totalprice."/-"?></h5>
                    </td>

                    <td class="mt-5 m-5">
                        <form action="order.php" method="post" >
                            <input type="hidden" name="id" value="<?php echo $product['id']?>">
                            <button class="btn btn-success fw-bold fs-5 mt-3" type="submit" name="place_order">Place Order</button>
                        </form>
                    </td>
                </tr>
             </div>
        </tbody>
      </table>
      <?php
            } //if ended
            else{
                echo "<h3 class='mt-3 text-center'>
                Your Cart is empty!!
                </h3>";
            }

            include("shared/footer.php");
      ?>