<?php
session_start();
?>
<?php
ob_start();

if (!isset($_SESSION['username'])){
	
	header('Location: ../index.php');
	}

include("../prossec/connect.php");	



	
	$query3=  " select * from section " ;

$result3 = mysqli_query($connection, $query3);


if(!$result3){
	echo "databse query Failed";
	die();
	}




if($_SERVER['REQUEST_METHOD']=='POST'){

if(isset($_POST['submit_section'])){

	 
   
    $section= $_POST['section'];
   
	
	
	
	
	
		
		 $query4 = "INSERT INTO section (section_name) VALUES('{$section}')";

  $result4 = mysqli_query($connection, $query4);
    
		$trooo ="تمت الاضافه  ";
	if(!$result4){	
		
		$error ="انا مالي ";
		
	
	}
}

if(isset($_POST['Submit_item'])){



 $name_item= $_POST['name_item'];
	 
   
    $id_section= $_POST['id_section'];
   
 $query5 = "INSERT INTO item (item_name,level) VALUES('{$name_item}','{$id_section}')";

  $result5 = mysqli_query($connection, $query5);
    
		$trooo1 ="اتم الاضافه ";
	if(!$result5){	
		
		$error1 ="انا مالي ";
		
	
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
        <title> اضافة مواد وشعب</title>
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
        <div class="container wow bounceInUp" data-wow-duration="2s" >
        
        
        <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" style="text-align:center">
            
     <b> اضافة ماده </b>
     <br> <br> <br>
      <p style="color:#0F3"> <?php  if (!empty($error1 )){echo $error1; };?></p> 
            <p style="color:#C0F"> <?php  if (!empty($trooo1  )){echo $trooo1 ; };?></p>
                </div>
              
            </div></div>
        
        
        <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
              <label for="uname"><b>اسم الماده</b></label>
    
       <input type="text"  name="name_item" required>
           
                </div>
              
            </div></div>
             <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
              <label for="psw" >المستوي    </label>
                  
     <select name="id_section" >
        
   
  <option value="الاول ">الاول</option>
  
  <option value="الثاني ">الثاني</option>
           <option value="الثالث ">الثالث</option>
           <option value="الرابع ">الرابع</option>
           
                </div>
              
            </div></div>
            
            
            <div class="row">
    <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" style="margin-top:15px">
     <input type="submit" value="اضافه" name="Submit_item" >
     </form>
                </div>
              
            </div>
            </div>




 <div class="row" style="margin-top:20px"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" style="text-align:center">
            
     <b> اضافة شعبه </b>
           <br> <br> <br>
           <p style="color:#0F3"> <?php  if (!empty($error )){echo $error; };?></p>
            <p style="color:#C0F"> <?php  if (!empty($trooo  )){echo $trooo ; };?></p> 
                </div>
              
            </div></div>
        
        
        <div class="row"> 
   
            <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
              <label for="uname"><b>اسم الشعبه</b></label>
    
       <input type="text"  name="section" required>
           
                </div>
              
            </div></div>
            
            
            
            <div class="row" style="margin-bottom:25px">
    <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12">
                     
                <div class="researches" >
     <input type="submit" value="اضافه" name="submit_section" >
     </form>
                </div>
              
            </div>
            </div>
    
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