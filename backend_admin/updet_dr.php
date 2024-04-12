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

 if(!empty( $_GET['id_doctor'])){

	$doctor= $_GET['id_doctor'];
	$query4=  " SELECT id_dr,name_dr,imag_dr,posetion FROM `dr` WHERE id_dr = '{$doctor}' " ;

$result4= mysqli_query($connection, $query4);
$dr= mysqli_fetch_assoc($result4);}

if($_SERVER['REQUEST_METHOD']=='POST'){

if(isset($_POST['submit_dr']))
{
	

	$doctor2 = $_POST['doctor'];
	$postin = $_POST['postin'];

		 $qquery5 = "UPDATE `dr` SET `posetion` = '{$postin}' WHERE `dr`.`id_dr` = '{$doctor2}'";

  $result5= mysqli_query($connection, $qquery5);
  
$query4=  " SELECT id_dr,name_dr,imag_dr,posetion FROM `dr` WHERE id_dr = '{$doctor2}' " ;

$result4= mysqli_query($connection, $query4);
$dr= mysqli_fetch_assoc($result4);
$trooo1="تم تعديل رتية الوظيفه بنجاح";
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
        <title>تعديل</title>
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
             
                 
 <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     <div class="row"> 
                <div class="dragat" >
              <h4 > <img class="imgpersonaltabol" src="../images/<?php echo $dr['imag_dr'];  ?>" />
                        <b ><?php echo $dr['name_dr'];  ?></b>
                        </h4>
                          <h4 > 
                        <b >الرتبه الوظفيه:</b>
<b >  <?php  if ($dr['posetion']== 0){echo " أ/دكتور"; };?></b> <b >  <?php  if ($dr['posetion']== 1){echo "دكتور"; };?></b>
<b >  <?php  if ($dr['posetion']== 2){echo "مساعد اساتذ"; };?></b> <b ><?php  if($dr['posetion']== 3){echo "استاذ"; };?></b>
                        </h4>
        </div>              
    </div>
    </div>
        
        <div class="row"> 
    <p style="color: crimson"> <?php  if (!empty($error3 )){echo $error3; };?></p>

  
                <p style="color:#C0F"> <?php  if (!empty($trooo1  )){echo $trooo1 ; };?></p>
           <form method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>">
  <?php if(empty ($doctor)) { ?>
<input type="hidden" value="<?php echo $doctor2;  ?>" name="doctor" >
   <?php  } ?>
    <?php if(empty ($doctor2)) { ?>
<input type="hidden" value="<?php echo $doctor;  ?>" name="doctor" >
   <?php  } ?>
     <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 
          <label>تعديل الرتيه الوظفيه</label>
                  
     <select name="postin" >
        
   <option value="0 "> أ/دكتور </option>
  <option value="1 "> دكتور </option>
  <option value="2">مساعد اساتذ</option>
  <option value="3"> استاذ</option>
  </select>
      </div>
    </div>
   
    
     
   
    
    
    <div class="row">
         <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"> 

      <input type="submit" value="تعديل" name="submit_dr">
    </div></div>
  </form>

    
          </div></div>
       
   
        
       

<script src="../js/jquery-3.2.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/script.js"></script>
         <script src="../js/wow.min.js"></script>
         <script>
              new WOW().init();
              </script>
</body>
</html>