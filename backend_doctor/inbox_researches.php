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
	


	
	$query5=  "SELECT lecture.*,doctor.*,item.*,section.*  FROM `lecture`
INNER JOIN doctor ON lecture.Doctor_id = doctor.Doctor_id
INNER JOIN item ON lecture.item_id = item.item_id
INNER JOIN section ON lecture.section_id = section.section_id WHERE doctor.Doctor_id ='{$id_usar}' " ;

$result15 = mysqli_query($connection, $query5);


?>




<!DOCTYPE html>
<html>
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> الذي تم اضافته</title>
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
.dragat select{padding:10px; font-size:20px ;display: inline-block; width:50%; margin-right:5px}
.dragat option{padding:10px; font-size:20px ; margin:15px}
.dragat {display: inline-block; background-color: white; width: 100% ;padding: 20px; margin-bottom:20px}
.imgpersonaltabol{
                 height: 60px;
                 width: 60px;
                 border-radius: 9px 9px 9px 9px;
				 margin:0px;
             }

.dragat input[type=submit] {
  width: 25%;

  color: white;
  padding: 14px 20px;
  margin-right:8%;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  display:inline-block;
}
input[type=submit] {
  width: 100%;
  color: white;
  padding: 14px 0px;
  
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
    
      <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////    
        
         <?php
include("sidenav.php");
?>
    
        
     
       <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
   
 

         <!--////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////*/!-->
        
      <div class="leftable" style="margin-top:80px"> 
        <div class="container-fluid wow bounceInUp" data-wow-duration="2s">            

    
    <div class="row"> 
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    
 

            
         

    <br> 
    <table class="table table-bordered">
    <thead >
      <tr class="toptabol">
          <th>رقم المحاضره </th>
           <th>اسم المحاضره </th>
         <th>الماده   </th>
         <th>الشعبه</th>
        <th>الملف  </th>
         
        
        
      </tr>
    </thead>
    <tbody>
     <?php  if (!empty($result15)){ ?> 
    <?php while($search= mysqli_fetch_assoc($result15)) { ?>
      <tr>
           <td style="text-align:center; margin-top:50px"><?php echo $search['Lecture_numbr'];  ?></td>
              <td style="text-align:center; margin-top:50px"><?php echo $search['Lecture_name'];  ?></td>
                        

 <td style="text-align:center; margin-top:50px"><?php echo $search['item_name'];  ?></td>
 <td style="text-align:center; margin-top:50px"><?php echo $search['section_name'];  ?></td>

  
<td style="text-align:center; margin-top:50px">
<a href="../matrail/<?php echo $search['Lecture_file'];  ?>" target="_blank"> فتح  </a>
   </tr>
      <?php  } ?>
    
       <?php  } ?>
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
              </script>
    </body>
</html>