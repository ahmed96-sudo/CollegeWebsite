<?php	
include("prossec/connect.php");	

if(isset($_GET['section']))
{
 $section=  $_GET['section'];
   //$section= 1;
$query5=  "SELECT lecture.*,doctor.*,item.*,section.*  FROM `lecture`
INNER JOIN doctor ON lecture.Doctor_id = doctor.Doctor_id
INNER JOIN item ON lecture.item_id = item.item_id
INNER JOIN section ON lecture.section_id = section.section_id WHERE section.section_id ='{$section}' " ;

$result15 = mysqli_query($connection, $query5);

}
?>








<!doctype html>

<html>
<head>
<meta charset="utf-8">
<title>الصفحه الرئيسيه</title>
<link href="home.css" rel="stylesheet" type="text/css">
<style type="text/css">
body {
    background-color:#FFFFFF;
}
    
    
    
    
    
    
    #customers {

  border-collapse: collapse;
  width: 100%;
     direction: rtl;
       text-align: center
}
#ce {
 direction: rtl;
       text-align: center
       }
#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
    direction: rtl
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;

  background-color: #4CAF50;
    direction: rtl
  color: white;
}
    
    
      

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
      <li><a href="index.php">الصفحه الرئيسيه</a></li>    
      
<div class="dropdown">
  <li class="dropbtn">المحاضرات</li>
  <div class="dropdown-content">
    <a href="lecture.php?section=1">محاسبه</a>
    <a href="lecture.php?section=1"> داره</a>
    <a href="lecture.php?section=1"> نظم المعلومات ادارايه</a>
  </div>
</div>
      <li><a href="Event.php">نبذه عنا</a></li>
  
   <li><a href="login.php"> صفحه الدخول للدكتور </a></li>
   <li><a href="studs_login.php"> صفحه الدخول للطلاب </a></li>
      <li><a href="c.php">اتصل بنا</a></li>
     </ul>
    
 <form class="search-form">
     
     <input type="text" placeholder="بحث">
     <button>بحث</button>
     
 </form>
        
    </nav>
 



<center>
  <h1>نظام موقع الكتروني تعليمي</h1>
  <h4>التابع للمعهد العالي للعلوم الاداريه بالجيزه طموه</h4>
</center>
<br>

	<center>





	
	
	
<table id="customers">
  <tr>
    <th> الماده </th>
    <th>اسم الدكتور </th>
      <th>رقم المحاضره</th>
    <th>عنوان المحاضره</th>
       <th>الملف</th>
  </tr>
    
    <?php  if (!empty($result15)){ ?> 
    <?php while($search= mysqli_fetch_assoc($result15)) { ?>
    
  <tr>
    <td><?php echo $search['item_name'];  ?> </td>
    <td> <?php echo $search['Doctor_name'];  ?></td>
    <td><?php echo $search['Lecture_numbr'];  ?></td>
       <td><?php echo $search['Lecture_name'];  ?></td>
    <td><a href="../matrail/<?php echo $search['Lecture_file'];  ?>" target="_blank"> فتح  </a>></td>
  </tr>
    
      <?php  } ?>
    
       <?php  } ?>
   
</table>

	</center>

        
        


			<br>
<script type="text/javascript" src="js/main.js"></script>
	<br>
	<br>	<br>
	<br>
	<br>

	<br>
<div id="footer" style="margin-top: 207px;">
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
	
	
	
