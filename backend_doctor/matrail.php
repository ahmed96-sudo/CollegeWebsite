<?php
session_start();
?>
<?php
ob_start();

if (!isset($_SESSION['username'])){
	
	header('Location: ../index.php');
	}

include("../prossec/connect.php");	



	$id_usar =$_SESSION['username'];
	
	
	$query5=  " SELECT * FROM `item` " ;

$result5 = mysqli_query($connection, $query5);


	$query554=  " SELECT * FROM `section` " ;

$result154 = mysqli_query($connection, $query554);

?>	
    
    
    
    
    
<?php 
if($_SERVER['REQUEST_METHOD']=='POST'){

if(isset($_POST['matrail'])){
	
	
$filess = $_FILES['filess']['name'];	
	


	
//upload _FILES

$uploaddir = '../matrail/';
$uploadfile = $uploaddir . basename($_FILES['filess']['name']);

if (move_uploaded_file($_FILES['filess']['tmp_name'], $uploadfile)) {

//print_r($_FILES);

//var_dump($_FILES);

// 2. Insert data to database.
    $Lecture_name = $_POST['Lecture_name'];     

     $Lecture_numbr = $_POST['Lecture_numbr'];
     $id_doctor = $_POST['id_doctor'];
 $section_id = $_POST['section_id'];
    $id_item_matail= $_POST['id_item_matail'];
  

		 $query_material = "INSERT INTO `lecture` (`Lecture_name`, `Lecture_numbr`, `Lecture_file`, `Doctor_id`, `section_id`, `item_id`)
		  VALUES ('{$Lecture_name}', '{$Lecture_numbr}', '{$filess}', '{$id_doctor}', '{$section_id}', '{$id_item_matail}')";

   mysqli_query($connection, $query_material);
 

$erore = "تم رفع الملف بناح";

	}
	
	else{
	
		$erore = "الملف غير صالح الرجاء التاكدد من نوع الملف بانه بصيغة pdf";
		}
	}
}



?>




<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> تنزيل ملخص المحاضرات</title>
        <link rel="stylesheet" href="../css/normalize.css"/>
        <link rel="stylesheet" href="../css/bootstrap.min.css"/>
     <link rel="stylesheet" href="../css/bootstrap-rtl.min.css"/>
      <link rel="stylesheet" href="../css/animate.css">
     <link rel="stylesheet" href="../css/contnar_left_usar.css"/>
        <link rel="stylesheet" href="../css/sidenav.css"/>
      
       
        <!--[if lt IE 9]> -->
          <script src="../js/html5shiv.min.js"></script>
          <script src="../js/respond.min.js"></script>
       
      
    </head>
    <body>
        
 
        
            <?php
include("navbar.php");
?>
    
      <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->    
        
         <?php
include("sidenav.php");
?>
    
        
     
       <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
   
 

         <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
        <div class="left"> 
        <div class="container wow bounceInUp" data-wow-duration="2s">   
              <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">  
<div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
            <h3> <?php if (!empty($erore)){echo $erore;  };?> </h3>
                 
                <div class="researches" >
              <label for="uname"><b> المحاضره</b></label>
      <input type="file" placeholder="Enter Username" name="filess" >
     
           
                </div>
              
            </div></div>
                  
                  <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
        
                 
                <div class="researches" >
              <label for="uname"><b> اسم المحاضره </b></label>
      <input type="text" placeholder=" " name="Lecture_name" >
     
           
                </div>
              
            </div></div>
                  
                  
                  
                  <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
        
                 
                <div class="researches" >
              <label for="uname"><b> رقم المحاضره </b></label>
      <input type="text" placeholder=" " name="Lecture_numbr" >
     
           
                </div>
              
            </div></div>
                  
            <input type="hidden" name="id_doctor" value="<?php echo $id_usar;   ?>">
            <div class="row">
                  <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
                <label for="psw" >الماده    </label>
                  
     <select name="id_item_matail" >
        
   <?php while($item= mysqli_fetch_assoc($result5)) { ?>
<option value="<?php echo $item['item_id'];  ?> "> <?php echo $item['item_name'];  ?> </option>
 <?php } ?>
</select>
                </div>
                      
                      
                      <div class="researches" >
                <label for="psw" > الشعبه   </label>
                  
     <select name="section_id" >
        
   <?php while($item132= mysqli_fetch_assoc($result154)) { ?>
<option value="<?php echo $item132['section_id'];  ?> "> <?php echo $item132['section_name'];  ?> </option>
 <?php } ?>
</select>
                </div>
              
            </div>
             
              
            </div>
            <div class="row">
    <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
     <input type="submit" value="تحميل" name="matrail">
    
                </div>
              
            </div>
            
            </div>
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