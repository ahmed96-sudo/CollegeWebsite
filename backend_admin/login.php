<?php 
session_start();
?>
<?php
         
include("../prossec/connect.php");


if(isset ($_POST['submit'])){
	
	
	$usar_name=  filter_var($_POST['username'],FILTER_SANITIZE_STRING);
	
	$pass = filter_var($_POST['pass'],FILTER_SANITIZE_STRING);
	

	if ($usar_name == admin && $pass == 1234){
		
		$_SESSION['username'] = $usar_name;
		$_SESSION['password'] = $pass;
	
		header('Location:shwo_docktor.php');

	}   else{
		$error ="يرجي التاكد من الرقم السري او اسم المستخدم ";
		
	}

	}


?>



<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> صفحة دخول المدريين</title>
        <link rel="stylesheet" href="../css/normalize.css"/>
        <link rel="stylesheet" href="../css/bootstrap.min.css"/>
         <link rel="stylesheet" href="../css/bootstrap-rtl.min.css">
      <link rel="stylesheet" href="http://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css">
                <link rel="stylesheet" href="../css/animate.css">
        <link rel="stylesheet" href="../css/footer.css"/>
         <link rel="stylesheet" href="../css/navbar_index.css"/>
         
        <link rel="stylesheet" href="../css/style_login.css"/>
        <!--[if lt IE 9]> -->
          <script src="../js/html5shiv.min.js"></script>
          
       
    </head>
    <body>
        
        
        
        
        
     
           
        
        
        
        
      
        
        
        
        
        
        
        
        
        
        
        
        
        
        
          <!---------------------------------------------------->
        
        
        

<div class="container" style="margin-top:100px; margin-bottom:30px">
 <div class="row">
     <!---------------------------------------------------->
          <div class="col-lg-6 col-md-6 col-sm-6 col-sm-11 wow bounceInRight" data-wow-duration="2s" >
                            
                          <h1 class="log"><strong style="font-size:50px"><b>G I Z A</b></strong> </h1>
                             <h1 class="log"><strong style="font-size:50px"><b>معهد الجيزه</b></strong> </h1>
                             <h1 class="log"><strong style="font-size:40px">العالي للعلوم الاداريه</strong> </h1>
                            <div class="description">
                            <img class="newsimg" src="../images/Logo.png">
                            	
                            </div>
   
                        </div>  
      <!---------------------------------------------------->
     <div class="col-lg-6 col-md-6 col-sm-9 col-sm-11 wow bounceInLeft" data-wow-duration="2s" >
                        	<div class="form-top">
                        		
                        			<h1>مرحبا بك</h1>
 <p style="color: crimson"> <?php  if (!empty($error )){echo $error; };?></p></div>
         
               <div class="form-bottom">
<form  action="" method="post" >

<label ><h3>اسم المستخدم </h3></label>                       
<input type="text" name="username" placeholder="Username..." class="form-username form-control" required>
 

<label ><h3>الرقم السري </h3></label>
<input type="password" name="pass" placeholder="Password..." class="form-password form-control" required>
	  
	<button type="submit" class="btn" name="submit">دخول </button>
	</form>
		          
         
         </div>
     </div>      
                
    </div>
</div>    

      



<!------------------------------------------------------>
        
        
  


<script src="../js/jquery-3.2.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/script.js"></script>
         <script src="../js/wow.min.js"></script>
         <script>
              new WOW().init();
              </script>
    </body>
</html>