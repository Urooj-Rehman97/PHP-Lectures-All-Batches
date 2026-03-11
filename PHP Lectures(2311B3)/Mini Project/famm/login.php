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
      <section class="why_section layout_padding">
         <div class="container">
         <?php 
         include("shared/connection.php");
         session_start();
         if(isset($_POST['loginbtn'])){
            $email = $_POST['email'];
            $password = $_POST['password'];
            $sql = "SELECT * FROM users WHERE user_email = '{$email}' AND user_password = '{$password}'";
            $result = mysqli_query($conn,$sql);
            $row = mysqli_fetch_assoc($result);
            if(mysqli_num_rows($result)>0){
               if($row['user_role_id' == 1]){
                  $_SESSION['u_id'] = $row['user_id'];
                  $_SESSION['u_name'] = $row['user_name'];
                  $_SESSION['u_email'] = $row['user_email'];
                  $_SESSION['u_password'] = $row['user_password'];
                  $_SESSION['u_role_id'] = $row['user_role_id'];
                  header("Location: AdminPanel.php");
               }else{
                  $_SESSION['u_id'] = $row['user_id'];
                  $_SESSION['u_name'] = $row['user_name'];
                  $_SESSION['u_email'] = $row['user_email'];
                  $_SESSION['u_password'] = $row['user_password'];
                  $_SESSION['u_role_id'] = $row['user_role_id'];
                  header("Location: index.php");
               }
            }else{
               echo "<script>alert('Login Denied: Invalid Email or Password')</script>";
            }
         } 
         ?>
            <div class="row">
               <div class="col-lg-8 offset-lg-2">
                  <div class="full">
                     <form action="" method="post">
                        <fieldset>
                           <input type="email" placeholder="Enter your email address" name="email" required />
                           <input type="password" placeholder="Enter password" name="password" required />
                           <input type="submit" value="Login" name="loginbtn"/>
                           <a href="register.php">Create new Account</a>
                        </fieldset>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end why section -->
   

      <div class="cpy_">
         <p>© 2021 All Rights Reserved By <a href="https://html.design/">Free Html Templates</a></p>
      </div>
      <!-- jQery -->
      <script src="js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="js/custom.js"></script>
   </body>
</html>