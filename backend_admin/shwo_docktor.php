<?php
session_start();
?>
<?php
ob_start();

if (!isset($_SESSION['username'])){
	
	header('Location: ../index.php');
	}

include("../prossec/connect.php");	

	
	$query4=  "SELECT * FROM `doctor` " ;

$result4= mysqli_query($connection, $query4);


if(!$result4){
	echo "databse query Failed";
	
	}
	
	

?>

<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> الصفحه الرئسيه</title>
        <link rel="stylesheet" href="../css/normalize.css"/>
        <link rel="stylesheet" href="../css/bootstrap.min.css"/>
     <link rel="stylesheet" href="../css/bootstrap-rtl.min.css"/>
      <link rel="stylesheet" href="../css/animate.css">
     <link rel="stylesheet" href="../css/contnar_left_usar.css"/>
        <link rel="stylesheet" href="../css/sidenav.css"/>
      
       
        <!--[if lt IE 9]> -->
          <script src="../js/html5shiv.min.js"></script>
          <script src="../js/respond.min.js"></script>
       <style>
	   .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th{
padding: 15px;}

.table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th {
    border: 4px solid white;
	    padding: 3px;
}
.toptabol{background-color: #a9a5a5f0;}
td{
background-color: beige; padding: 0px;}
.h4, .h5, .h6, h4, h5, h6 {margin-top: 3px;

margin-bottom: 0px;}
.dragat select{padding:10px; font-size:25px ;display: inline-block; width:50%}
.dragat option{padding:10px; font-size:25px ; margin:15px}
.dragat {display: inline-block; background-color: white; width: 100% ;padding: 20px; margin-bottom:20px}
.imgpersonaltabol{
                 height: 60px;
                 width: 60px;
                 border-radius: 9px 9px 9px 9px;
				 margin:0px;
             }

.dragat input[type=submit] {
  width: 25%;
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin-right:8%;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  display:inline-block;
}


       </style>
      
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
        
      <div class="leftable" > 
        <div class="container-fluid wow bounceInUp" data-wow-duration="2s">      
<div class="row"> 
   
       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     
                <div class="dragat" >
                <input id="myInput" type="text" placeholder="Search.." style="margin-left:50%">
        </div>
        </div>              
    </div>
    
    <div class="row"> 
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    
   

    
    <table class="table table-bordered">
    <thead >
      <tr class="toptabol">
          <th>الرقم الوظيفي  </th>
         <th>الاسم  </th>
     
<!--         <th>تعديل </th>-->
        <th>حذف </th>
        
        
      </tr>
    </thead>
    <tbody  id="myTable">
    
       <?php while($dr= mysqli_fetch_assoc($result4)) { ?>
      <tr>
           <td style="text-align:center; margin-top:50px"><?php echo $dr['Doctor_id'];  ?></td>
           <td><h4 > 
                        <b ><?php echo $dr['Doctor_name'];  ?></b>
                        </h4></td>
  
       
<!--
        <td style="text-align:center; margin-top:50px">
       <a href="updet_dr.php?id_doctor=<//?php echo $dr['Doctor_id'] ;?> "> تعديل  </a></td>
-->
          
        <td style="text-align:center; margin-top:50px">
        <a onclick='confirm_Delete(this);return false;' href="../prossec/delet.php?id_doctor=<?php echo $dr['Doctor_id'] ;?> ">حذف  </a></td>
       
          
       
      </tr>
      
     <?php }  ?>
      
    </tbody>
  </table>
 
  </div>
            </div>
    
            </div>
              
            </div>
       
 
<script src="../js/jquery-3.2.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script src="../js/script.js"></script>
         <script src="../js/wow.min.js"></script>
         <script>
              new WOW().init();
         
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});

	
function confirm_Delete(anchor)
{
   var conf = confirm('هل انت متاكد هذا الحذف يؤدي الي حذف جميع البيانات المتعلقه بهذا الشخص');
   if(conf)
      window.location=anchor.attr("href");
}
 
</script>

    </body>
</html>