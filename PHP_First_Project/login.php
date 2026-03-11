<?php
// include("shared/nav.php");
include("shared/connection.php");

?>
<!DOCTYPE html>
<html>
   <head>
      <!-- Basic -->
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <!-- Mobile Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <!-- Site Metas -->
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="images/favicon.png" type="">
      <title>Famms - Fashion HTML Template</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
      <!-- font awesome style -->
      <link href="css/font-awesome.min.css" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="css/style.css" rel="stylesheet" />
      <!-- responsive style -->
      <link href="css/responsive.css" rel="stylesheet" />
   </head>
   <body>
      <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Login</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
      <!-- why section -->
       <?php
       session_start();
         if(isset($_SESSION['user_name']))
         {
             header("location:index.php");
         }
      
       if(isset($_POST['loginbtn'])){
          $user_email = $_POST['email'];
          $user_password = $_POST['password'];
          $sql = "SELECT * from users WHERE user_email = '{$user_email}' AND user_password = '{$user_password}' ";
          $run = mysqli_query($conn,$sql);
          $row = mysqli_fetch_assoc($run);
          if(mysqli_num_rows($run)>0){
             if($row['user_role_id'] == 1){
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $row['user_name'];
                $_SESSION['user_email'] = $row['user_email'];
                $_SESSION['user_password'] = $row['user_password'];
                header("Location:../Admin_Panel/index.php");
             }else{
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $row['user_name'];
                $_SESSION['user_email'] = $row['user_email'];
                $_SESSION['user_password'] = $row['user_password'];
                header("Location:index.php");
             }
          }else{
             echo "<script>alert('Login denied: Invalid email or password')</script>";
          }
       }
       ?>
      <section class="why_section layout_padding">
         <div class="container">
         
            <div class="row">
               <div class="col-lg-8 offset-lg-2">
                  <div class="full">
                     <form action="" method="POST">
                        <fieldset>
                           <input type="email" placeholder="Enter your email address" name="email" required />
                           <input type="password" placeholder="Enter password" name="password" required />
                           <input type="submit" value="Login" name="loginbtn"/>
                        </fieldset>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end why section -->

    <?php
    include("shared/footer.php");
    ?>