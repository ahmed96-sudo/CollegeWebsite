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
	
	$query5=  "SELECT dr.name_dr,dr.imag_dr,newos_privet_usr.id_newos,newos_privet_usr.tha_newos FROM `newos_privet_usr` INNER JOIN dr ON dr.id_dr=newos_privet_usr.id_publisher WHERE dr.id_dr = '{$id_usar}' ORDER BY `newos_privet_usr`.`id_newos` DESC" ;

$result5 = mysqli_query($connection, $query5);
	
?>




<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> سجل المنشورات</title>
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
          <?php while($newos = mysqli_fetch_assoc($result5)) { ?>           
<div class="row"> 
   
                    <div class="col-lg-8 col-md-9 col-sm-11 col-xs-12"  >
                     
                <div class="newoos">
                    <h2 >
                      <img class="imgpersonaltabol"  src="../images/<?php echo $newos['imag_dr'];  ?>"  />
                        <b >  <?php echo $newos['name_dr'];  ?></b>
                         <p style="float:left; font-size:25px; margin-left:20px;" >
<a onclick='confirm_Delete(this);return false;' href="../prossec/delet.php?id_newo=<?php echo $newos['id_newos'] ;?> " style="text-decoration:none">حذف</a>
       </p>

                        </h2>
                       

                   <p class="newstext">
                     <?php echo $newos['tha_newos'];  ?>
                    
                    </p>
     
                </div>
                
            </div>
                  
            </div>
    <?php } ?>
            </div></div>
       
   
        
       

<script src="../js/jquery-3.2.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/script.js"></script>
         <script src="../js/wow.min.js"></script>
         <script>
              new WOW().init();
			  
			  function confirm_Delete(anchor)
{
   var conf = confirm('هذا يؤدي الي حذف الخبر من عند جميع الاشخاص الذي لهم المقدره علي رؤيته هل انت متاكد من ذلك');
   if(conf)
      window.location=anchor.attr("href");
}
              </script>
    </body>
</html>