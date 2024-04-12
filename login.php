<?php
session_start();
include("prossec/connect.php");

?>
<?php



if($_SERVER['REQUEST_METHOD']=='POST'){
if(isset($_POST['submit_login'])){
	
	
	$username = filter_var($_POST['username'],FILTER_SANITIZE_STRING);
	$password = filter_var($_POST['password'],FILTER_SANITIZE_STRING);
	
	
	
	  $query2 = " SELECT * FROM `doctor` WHERE Doctor_id = '{$username}' and password = '{$password}' ";
	
	$result2 = mysqli_query($connection, $query2);
	$user2 = mysqli_fetch_assoc($result2);  


	if ($username == $user2['Doctor_id'] && $password == $user2['password'] ){
		
		$_SESSION['username'] = $username;
		
		header('Location: backend_doctor/inbox_researches.php');

	
	}
	else{
		$error1 =" - يرجي التاكده من الرقم الخاص او الرقم السري -";
		
	}
	}}
	?> 
<!doctype html>
<html>
    <head>
        <title>log in</title>
        <link rel="stylesheet" type="text/css" href="style.css">
        <style>
        
          

.dropbtn {

  color: white;


  border: none;
}

.dropdown {
  position: relative;
  display: inline-block;
    
    float: right
}

.dropdown-content {
  display: none;
  position:fixed;
  background-color: #f1f1f1;
/*  min-width: 120px;*/
        text-align: center;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
        margin-top: 61px;
    direction: rtl
}

.dropdown-content a {
  color: black;
  padding: 1px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {background-color: #ddd;}

.dropdown:hover .dropdown-content {display: block;}
        
        </style>
    </head>
<body>
    
<nav class="menu">
     <ul>
      <li><a href="Event.php">نبذه عنا</a></li>
  
   <li><a href="studs_login.php"> صفحه الدخول للطلاب </a></li>
      <li><a href="c.php">اتصل بنا</a></li>
     </ul>
    
 <form class="search-form">
     
     <input type="text" placeholder="بحث">
     <button>بحث</button>
     
 </form>
        
    </nav>
     
    <div class="box">
        
        <h2>صفحة الدخول للدكتور</h2>
        	<h3 style="color:#F00">   <?php  if (!empty($error1 )){echo $error1; };?></h3>
        <form  action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" >
            
            <div class="inputBox">
             <input type="" name="username" required="">
             <label>اسم المستخدم</label>
            </div>
            <div class="inputBox" >
                <input type="password" name="password" required="">
                <label>الرقم السري </label>
                
				
	    <br>
		  	    <br>
	  
	    
				
	</div>
        <center>    
    <input type="submit" name="submit_login" value="Submit">
				      
		</center>
  </form>
    </div>
			<br>
			<br>

			<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		<br>
			<br>

			<br>		
			<br>

			<br>		
<div id="footer" style="margin-top: 207px">
  <p>نظام موقع الكتروني تعليمي  &copy;2019-2020</p>
<ul>
<style>
      #socialbdrssliding a{font-family: 'Open Sans', Helvetica, Arial, sans-serif;width: 40px;transition:width 0.4s;-webkit-transition:width 0.4s;-moz-transition:width 0.4s;overflow: hidden;}#socialbdrssliding a:hover{width: 100px;overflow: hidden;}#socialbdrssliding {float: right;position: relative;height: 40px;}#socialbdrssliding ul { margin: 0; }#socialbdrssliding li,#socialbdrssliding li a,#socialbdrssliding li .bdrs-thumb,#socialbdrssliding li .bdrs-title {display: block;position: relative;width: 40px;height: 40px;}#socialbdrssliding li,#socialbdrssliding li a,#socialbdrssliding li .bdrs-title {float: left;width: auto;overflow: hidden;}#socialbdrssliding li a {width: 40px;line-height: 40px;color: #E9E9E9;font-size: 11px;font-weight: bold;text-shadow: 1px 2px 2px #000;text-decoration: none;}#socialbdrssliding li .bdrs-thumb { float: left; }#socialbdrssliding li.bdrs-facebook a { background-color: #3B5998; }#socialbdrssliding li.bdrs-facebook .bdrs-thumb { background: url("http://3.bp.blogspot.com/-5sEQcBjiYjQ/VE1S8fIjoMI/AAAAAAAAcXg/0kqO3wXqzIM/s1600/FACEBOOK.png") no-repeat 0 -40px; }#socialbdrssliding li.bdrs-gplus a { background-color: #d94a39; }#socialbdrssliding li.bdrs-gplus .bdrs-thumb { background: url("http://2.bp.blogspot.com/-qDVgmgp3_Eo/VE1TJ_gjX1I/AAAAAAAAcXo/ZbtVqnxMiP4/s1600/googleplus.png") no-repeat 0 -40px; }#socialbdrssliding li.bdrs-twitter a { background-color: #3CF; }#socialbdrssliding li.bdrs-twitter .bdrs-thumb { background: url("http://2.bp.blogspot.com/-wCHSN_3dksc/VE1TW_L8deI/AAAAAAAAcXw/hH-n_GApXmo/s1600/TWITTER.png") no-repeat 0 -40px; }#socialbdrssliding li.bdrs-rss a { background-color: #F88F16; }#socialbdrssliding li.bdrs-rss .bdrs-thumb { background: url("http://1.bp.blogspot.com/-qyRlRA4baBs/VE1TqHrZLjI/AAAAAAAAcX4/gxJvtjLeZYg/s1600/rssbd.png") no-repeat 0 -40px; }#socialbdrssliding li.bdrs-youtube a { background-color: #BD3518; }#socialbdrssliding li.bdrs-youtube .bdrs-thumb { background: url("http://4.bp.blogspot.com/-5dmv67RI4_E/VE1UDwXRpyI/AAAAAAAAcYA/TjjFwzLNpBk/s1600/youtube.png") no-repeat 0 -40px; }#socialbdrssliding li.bdrs-facebook a:hover, #socialbdrssliding li.bdrs-youtube a:hover, #socialbdrssliding li.bdrs-rss a:hover, #socialbdrssliding li.bdrs-twitter a:hover, #socialbdrssliding li.bdrs-gplus a:hover {background-color:#666;}</style>
    <!-- www.madad2.blogspot.com -->
    <div id="socialbdrssliding">
      <ul>
        <li class="bdrs-gplus">
          <a href="https://www.google.com.sa/" target="_blank" rel="nofollow" title="google">
            <div class="bdrs-thumb">
            </div>
            <div class="bdrs-title">
			 </div>
			   Google plas           

          </a>
        </li>
        <li class="bdrs-facebook">
          <a href="https://www.facebook.com" target="_blank" rel="nofollow" title="Facebook">
            <div class="bdrs-thumb">
            </div>
            <div class="bdrs-title">
FaceBook            </div>
          </a>
        </li>
        <li class="bdrs-twitter">
          <a href="https://twitter.com" target= "_blank" rel="nofollow" title="Twitter">
            <div class="bdrs-thumb">
            </div>
            <div class="bdrs-title">
              Twitter
            </div>
          </a>
        </li>
        <li class="bdrs-rss">
          <a href="https://en.wikipedia.org" target= "_blank" rel="nofollow" title="rss feed">
            <div class="bdrs-thumb">
            </div>
            <div class="bdrs-title">
              RSS feed
            </div>
          </a>
        </li>
        <li class="bdrs-youtube">
          <a href="https://www.youtube.com" target= "_blank" rel="nofollow" title="YouYube">
            <div class="bdrs-thumb">
            </div>
            <div class="bdrs-title">
              YouYube
            </div>	
          </a>
        </li>
      </ul>
    </div>
</ul>
<p>&nbsp;</p>
</div>
             
		

    
</body>    
</html>