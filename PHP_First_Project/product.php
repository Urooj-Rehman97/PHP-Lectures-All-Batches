<?php
include("shared/nav.php");
include("shared/connection.php");
if(isset($_POST['submit'])){
   $prod_id = $_POST['prod_id'];
   $query = "SELECT * FROM products WHERE prod_id = '{$prod_id}'";
   $run = mysqli_query($conn,$query);
   $data = mysqli_fetch_assoc($run);
   $id = $data['prod_id'];
   $name = $data['prod_name'];
   $price = $data['prod_price'];
   $image = $data['prod_image'];

   $cartarray = array(
      $name=>array(
         'name'=>$name,
         'id'=>$id,
         'price'=>$price,
         'quantity'=>1,
         'image'=>$image
      )
      );
   
      if(!isset($_SESSION['shopping_cart'])){
         $_SESSION['shopping_cart'] = $cartarray;
         echo "<script>alert('Product is added to your cart!')</script>";
      }else{
         $array_keys = array_keys($_SESSION['shopping_cart']);
         if(in_array($name,$array_keys)){
            foreach($_SESSION['shopping_cart'] as &$value){
               if($value['id'] === $_POST['prod_id']){
                  $value['quantity'] = $value['quantity']+1;
                  echo "<script>alert('Quanity of this Product in your Cart is ".$value['quantity']."')</script>";
                  break;
               }
            }
         }else{
            $_SESSION['shopping_cart'] = array_merge($_SESSION['shopping_cart'],$cartarray);
            echo "<script>alert('Another Product is Added to your Cart!')</script>";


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
                     <h3>Product Grid</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
      <!-- product section -->
      <section class="product_section layout_padding">
         <div class="container">
            <div class="heading_container heading_center">
               <h2>
                  Our <span>products</span>
               </h2>
            </div>
            <div class="row">
            <?php
               include("shared/connection.php");
               $sql = "SELECT * FROM products";
               $run = mysqli_query($conn,$sql);
               while($row = mysqli_fetch_assoc($run)){
               ?>
               <div class="col-sm-6 col-md-4 col-lg-3">
                  <div class="box">
                     <div class="option_container">
                        <div class="options">
                        <form action="" method="POST">
                           <input type="hidden" name="prod_id" value="<?php echo $row['prod_id'] ?>">
                           <?php if (isset($_SESSION['user_name'])) { ?>
                              <button type="submit" name="submit" class="btn btn-dark d-flex m-auto">Add to Cart</button>

                           <?php } else { ?>
                              <button type="button" name="button" class="btn d-flex m-auto"><a
                                    class="btn btn-secondary  d-flex m-auto" href="login.php">Add to Cart</a></button>

                           <?php } ?>
                        </form>
                        </div>
                     </div>
                     <div class="img-box">
                        <img src="<?php echo $row['prod_image'];?>" alt="">
                     </div>
                     <div class="detail-box">
                        <h5>
                           <?php echo $row['prod_name'];?>
                        </h5>
                        <h6>
                        <?php echo $row['prod_price'];?>
                      </h6>
                     </div>
                  </div>
               </div>
<?php }?>
            </div>
            <div class="btn-box">
               <a href="">
               View All products
               </a>
            </div>
         </div>
      </section>
      <!-- end product section -->
    <?php
    include("shared/footer.php");
    ?>