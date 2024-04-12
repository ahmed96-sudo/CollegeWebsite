<?php
session_start();
?>
<?php
ob_start();

if (!isset($_SESSION['username'])){
	
	header('Location: ../index.php');
	}

include("../prossec/connect.php");	

?>
<?php

 

	
	


if($_SERVER['REQUEST_METHOD']=='POST'){

if(isset($_POST['submit_dr'])){
	

	 $id_dr =filter_var($_POST['id_dr'],FILTER_SANITIZE_STRING);
    $name_dr= filter_var($_POST['name_dr'],FILTER_SANITIZE_STRING);
	$pass = $_POST['pass'];
	$tli = $_POST['tli'];
		 $query5 = "INSERT INTO `doctor` (`Doctor_id`, `Doctor_name`, `Doctor_tile`, `password`)  VALUES 
		 ('{$id_dr}', '{$name_dr}', '{$tli}', '{$pass}')";

  $result5= mysqli_query($connection, $query5);
  	$trooo1 ="تم التسجيل بناجاح ";
    
    
 if(!$result5)
 {
	$erore3= "databse query Failed";
}

}}

		
	
	


//var_dump($_SESSION);




?>
<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> اضافة دكتور</title>
        <link rel="stylesheet" href="../css/normalize.css"/>
        <link rel="stylesheet" href="../css/bootstrap.min.css"/>
     <link rel="stylesheet" href="../css/bootstrap-rtl.min.css"/>
        <link rel="stylesheet" href="../css/animate.css">
     <link rel="stylesheet" href="../css/contnar_left_usar.css"/>
        <link rel="stylesheet" href="../css/sidenav.css"/>
      
       <link rel="stylesheet" href="../css/form_admin.css"/>
        <!--[if lt IE 9]> -->
          <script src="../js/html5shiv.min.js"></script>
          <script src="../js/respond.min.js"></script>
       
      
    </head>
    <body>
        
 
        
   
  <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->      
         <?php
include("navbar.php");
?>
    
        
     
       <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
   
  <?php
include("sidenav.php");
?>

         <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
        <div class="left" > 
        <div class="container wow bounceInUp" data-wow-duration="2s">
        
        
        <div class="row"> 
    <p style="color: crimson"> <?php  if (!empty($error3 )){echo $error3; };?></p>
    <p style="color: crimson"> <?php  if (!empty($imag_erore1 )){echo $imag_erore1; };?></p>
    <p style="color: crimson"> <?php  if (!empty($imag_erore2 )){echo $imag_erore2; };?></p>
                <p style="color:#C0F"> <?php  if (!empty($trooo1  )){echo $trooo1 ; };?></p>
           <form method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
   <div class="row"> 
    <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 
        <label>الرقم الوظيفي  </label>
     
      
        <input type="text"  name="id_dr" placeholder="54870245" required>
      </div>
    </div>
               <br> <br> 
    <div class="row"> 
     <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 
        <label >الاسم </label>
     
      
        <input type="text"  name="name_dr" placeholder="الاسم" required>
      </div>
    </div>
 
               
               
               <br> <br> 
    <div class="row"> 
     <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 
        <label >رقم التليفون </label>
     
      
        <input type="text"  name="tli" placeholder="01" required>
      </div>
    </div>
   <br> <br> 
      <div class="row"> 
     <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 
        <label >الرقم السري </label>
     
      
        <input type="text"  name="pass" placeholder="الرقم السري" required>
      </div>
    </div>
 
     
   
     <br> <br> 
    
    <div class="row">
         <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 

      <input type="submit" value="اضافة" name="submit_dr">
    </div></div>
  </form>

    
            </div>
        
        </div>
       
        </div>
        
       

<script src="../js/jquery-3.2.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/script.js"></script>
         <script src="../js/wow.min.js"></script>
         <script>
              new WOW().init();
              </script>
    </body>
</html>