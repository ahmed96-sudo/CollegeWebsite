<?php
include("../prossec/connect.php");




	
	$query1 =  " SELECT * FROM `doctor` WHERE Doctor_id ='{$id_usar}'" ;

$result1 = mysqli_query($connection, $query1);

$user = mysqli_fetch_assoc($result1);

if(!$result1){
	echo "databse query Failed";
	die();
	} ;
	$uot_typ= explode(' ',$user['Doctor_name']);
$name_Studen2= $uot_typ[0];

if(!empty($uot_typ[1])){
$name_Studen3= $uot_typ[1];	
}
	

?>              
            <nav class="navbar navbar-default  navbar-fixed-top">
  <div class="container-fluid">
    <!-- Brand and toggle get grouped for better mobile display -->
    
        <div class="row">
        <div class="col-lg-2 col-md-2 co2-sm-2 col-xs-2 hidden-lg hidden-md" >
            <h4 style="margin-top: 30px">
            
          <span style="font-size:30px;cursor:pointer ;" onclick="openNav()" >&#9776;</span>
     
            </h4>
            
            </div>
             <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8" >
            
            <div class="imgnav">
         <img src="../images/Logo.png"/>
          <h4 >
         <b ><?php echo $name_Studen2; ?> <?php  if(!empty($uot_typ[1])){ echo$name_Studen3;};   ?>  </b></h4>
     
          </div>  
            </div>
           
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="float:left" >
            
            
              <img src="../images/Logo.png" style=" display:inline-block; margin-right: auto" width="70" height="80" />
            </div>
        
        
        
        </div>
   
    </div>
 
  
</nav>
      
   