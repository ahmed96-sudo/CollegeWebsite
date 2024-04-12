<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحه الرئيسيه</title>
    <link rel="stylesheet" href="home.css">
    <!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->
    <style type="text/css">
      .marquee {
          width: 90%;
          line-height: 50px;
          background-color: red;
          color: white;
          white-space: nowrap;
          overflow: hidden;
          box-sizing: border-box;
      }
      .marquee p {
          display: inline-block;
          padding-left: 100%;
          animation: marquee 2s linear infinite;
      }
      @keyframes marquee {
          0%   { transform: translate(0, 0); }
          100% { transform: translate(-100%, 0); }
      }
      body {
      background-color:#FFFFFF;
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
      .center {
        text-align: center;
      }
    </style>
  </head>
  <body>
    <nav class="menu">
      <ul>
        <li><a href="index.php">الصفحه الرئيسيه</a></li>   
        <div class="dropdown" style="cursor:pointer;">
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
    <div class="center" style="margin-bottom:30px;">
      <h1>نظام موقع الكتروني تعليمي</h1>
      <h4>التابع للمعهد العالي للعلوم الاداريه بالجيزه طموه</h4>
    </div>
    <marquee BGCOLOR="#99CCFF" WIDTH="90%" DIRECTION="right">
    التعليم الالكترونى : هو خدمة تعليمية تقوم بتقديم وإدارة المقررات الدراسيه والمحتوى التعليمي والأنشطه التعليمية وتوثيق الاتصال بين الطالب والمعلم من خلال الانظمة والبرامج المصممه والموظفة لخوادم الإنترنت أو الانترنت ومن خلال بيئة للتعليم والتعلم مصممة لتناسب العناصر الفاعلة في تقديم هذا النوع من الخدمة التعليميه وتتضمن بيئة التعليم الإلكتروني انماطا متعددة للتعلم لتناسب الطرق المختلفه التى يرى بها الفرد الأشياء أو يجمع بها المعلومات ويعالجها تصنيفا وتقييما واستخداما  والتعليم التقليدى وهو عملية منظمة ومخططة يؤديها المعلم، بهدف نقل المعلومات والمهارات المختلفة للطلبة، بالإضافة لتنمية اتجاهاتهم، وأفكارهم، وتختلف طرق التعليم، فهناك التعليم التقليدي، والإلكتروني، ومع عصرنا هذا أصبح التعليم من الأمور الضرورية والمهمة، حيث يساهم في تنشئة أحوال الدولة الاقتصادية، والسياسية، والاجتماعية، بالإضافة لجعلها من الدول القوية والمنافسة في مختلف المجالات
    </marquee>
    <div class="center" style="margin-bottom:40px;">
      <script>
        /*
        Cross browser Marquee script- (c) Dynamic Drive (www.dynamicdrive.com)
        For full source code, 100's more DHTML scripts, and Terms Of Use, visit http://www.dynamicdrive.com
        Credit MUST stay intact
        */
        //Specify the marquee's width (in pixels)
        var marqueewidth="1000px"
        //Specify the marquee's height
        var marqueeheight="25px"
        //Specify the marquee's marquee speed (larger is faster 1-10)
        var marqueespeed=2
        //configure background color:
        var marqueebgcolor="#99CCFF"
        //Pause marquee onMousever (0=no. 1=yes)?
        var pauseit=1
        //Specify the marquee's content (don't delete <nobr> tag)
        //Keep all content on ONE line, and backslash any single quotations (ie: that\'s great):
        var marqueecontent='<nobr>  التعليم الالكترونى : هو خدمة تعليمية تقوم بتقديم وإدارة المقررات الدراسيه والمحتوى التعليمي والأنشطه التعليمية وتوثيق الاتصال بين الطالب والمعلم من خلال الانظمة والبرامج المصممه والموظفة لخوادم الإنترنت أو الانترنت ومن خلال بيئة للتعليم والتعلم مصممة لتناسب العناصر الفاعلة في تقديم هذا النوع من الخدمة التعليميه وتتضمن بيئة التعليم الإلكتروني انماطا متعددة للتعلم لتناسب الطرق المختلفه التى يرى بها الفرد الأشياء أو يجمع بها المعلومات ويعالجها تصنيفا وتقييما واستخداما  والتعليم التقليدى وهو عملية منظمة ومخططة يؤديها المعلم، بهدف نقل المعلومات والمهارات المختلفة للطلبة، بالإضافة لتنمية اتجاهاتهم، وأفكارهم، وتختلف طرق التعليم، فهناك التعليم التقليدي، والإلكتروني، ومع عصرنا هذا أصبح التعليم من الأمور الضرورية والمهمة، حيث يساهم في تنشئة أحوال الدولة الاقتصادية، والسياسية، والاجتماعية، بالإضافة لجعلها من الدول القوية والمنافسة في مختلف المجالات</nobr>'
        ////NO NEED TO EDIT BELOW THIS LINE////////////
        marqueespeed=(document.all)? marqueespeed : Math.max(1, marqueespeed-1) //slow speed down by 1 for NS
        var copyspeed=marqueespeed
        var pausespeed=(pauseit==0)? copyspeed: 0
        var iedom=document.all||document.getElementById
        if (iedom)
        document.write('<span id="temp" style="visibility:hidden;position:absolute;top:-100px;left:-9000px">'+marqueecontent+'</span>')
        var actualwidth=''
        var cross_marquee, ns_marquee
        function populate(){
        if (iedom){
        cross_marquee=document.getElementById? document.getElementById("iemarquee") : document.all.iemarquee
        cross_marquee.style.left=parseInt(marqueewidth)+8+"px"
        cross_marquee.innerHTML=marqueecontent
        actualwidth=document.all? temp.offsetWidth : document.getElementById("temp").offsetWidth
        }
        else if (document.layers){
        ns_marquee=document.ns_marquee.document.ns_marquee2
        ns_marquee.left=parseInt(marqueewidth)+8
        ns_marquee.document.write(marqueecontent)
        ns_marquee.document.close()
        actualwidth=ns_marquee.document.width
        }
        lefttime=setInterval("scrollmarquee()",20)
        }
        window.onload=populate;
        function scrollmarquee(){
        if (iedom){
        if (parseInt(cross_marquee.style.left)>(actualwidth*(-1)+8))
        cross_marquee.style.left=parseInt(cross_marquee.style.left)-copyspeed+"px"
        else
        cross_marquee.style.left=parseInt(marqueewidth)+8+"px"
        }
        else if (document.layers){
        if (ns_marquee.left>(actualwidth*(-1)+8))
        ns_marquee.left-=copyspeed
        else
        ns_marquee.left=parseInt(marqueewidth)+8
        }
        }
        if (iedom||document.layers){
        with (document){
        document.write('<table border="0" cellspacing="0" cellpadding="0"><td>')
        if (iedom){
        write('<div style="position:relative;width:'+marqueewidth+';height:'+marqueeheight+';overflow:hidden">')
        write('<div style="position:absolute;width:'+marqueewidth+';height:'+marqueeheight+';background-color:'+marqueebgcolor+'" onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed">')
        write('<div id="iemarquee" style="position:absolute;left:0px;top:0px"></div>')
        write('</div></div>')
        }
        else if (document.layers){
        write('<ilayer width='+marqueewidth+' height='+marqueeheight+' name="ns_marquee" bgColor='+marqueebgcolor+'>')
        write('<layer name="ns_marquee2" left=0 top=0 onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed"></layer>')
        write('</ilayer>')
        }
        document.write('</td></table>')
        }
        }
      </script>
    </div>
    <marquee BGCOLOR="#99CCFF" WIDTH="90%" DIRECTION="right">
    أهداف المشروع : حيث يهدف المشروع الى 
    1-	عوائق المكان والزمان صعوبة المواصلات أو صعوبة الاتفاق على وقت واحد 
    2-	الا إتاحة الفرصة لأكبر عدد من فئات المجتمع للحصول على التعلم والتدريب 
    3-	تقليل تكلفة التعلم على المدى الطويل
    4-	التغلب على ستغلال الأمثـل للموارد البشرية والمادية حل مشكلة التخصصات النادرة 
    5-	تمكين الطالب من تلقي المادة العلمية بالأسلوب الذي يتناسب مع قدراته من خلال الطريقة المرئية أو المسموعة أو المقروءة 
    6-	نشر ثقافة التعلم و التدرب الذاتيين في المجتمع و التي تمكن من تحسين و تنمية قدرات المتعلمين و المتدربين بأقل تكلفة وبأدنى مجهود
    7-	إتاحة الفرصة للمتعلمين للتفاعل الفوري إلكترونيًا فيما بينهم من جهة و بينهم وبين المعلم من جهة أخرى من خلال وسائل البريد الإلكتروني و مجالس النقاش و غرف الحوار و نحوه 
    </marquee>
    <div class="center" style="margin-bottom:70px;">
      <script>
        /*
        Cross browser Marquee script- (c) Dynamic Drive (www.dynamicdrive.com)
        For full source code, 100's more DHTML scripts, and Terms Of Use, visit http://www.dynamicdrive.com
        Credit MUST stay intact
        */
        //Specify the marquee's width (in pixels)
        var marqueewidth="300px"
        //Specify the marquee's height
        var marqueeheight="25px"
        //Specify the marquee's marquee speed (larger is faster 1-10)
        var marqueespeed=2
        //configure background color:
        var marqueebgcolor="#DEFDD9"
        //Pause marquee onMousever (0=no. 1=yes)?
        var pauseit=1
        //Specify the marquee's content (don't delete <nobr> tag)
        //Keep all content on ONE line, and backslash any single quotations (ie: that\'s great):
        var marqueecontent='<nobr><font face="Arial">Thank you for visiting <a href="http://www.dynamicdrive.com">Dynamic Drive.</a> If you find this script useful, please consider linking to us by <a href="../link.htm">click here.</a> Enjoy your stay!</font></nobr>'
        ////NO NEED TO EDIT BELOW THIS LINE////////////
        marqueespeed=(document.all)? marqueespeed : Math.max(1, marqueespeed-1) //slow speed down by 1 for NS
        var copyspeed=marqueespeed
        var pausespeed=(pauseit==0)? copyspeed: 0
        var iedom=document.all||document.getElementById
        if (iedom)
        document.write('<span id="temp" style="visibility:hidden;position:absolute;top:-100px;left:-9000px">'+marqueecontent+'</span>')
        var actualwidth=''
        var cross_marquee, ns_marquee;
        function populate(){
        if (iedom){
        cross_marquee=document.getElementById? document.getElementById("iemarquee") : document.all.iemarquee
        cross_marquee.style.left=parseInt(marqueewidth)+8+"px"
        cross_marquee.innerHTML=marqueecontent
        actualwidth=document.all? temp.offsetWidth : document.getElementById("temp").offsetWidth
        }
        else if (document.layers){
        ns_marquee=document.ns_marquee.document.ns_marquee2
        ns_marquee.left=parseInt(marqueewidth)+8
        ns_marquee.document.write(marqueecontent)
        ns_marquee.document.close()
        actualwidth=ns_marquee.document.width
        }
        lefttime=setInterval("scrollmarquee()",20)
        }
        window.onload=populate;
        function scrollmarquee(){
        if (iedom){
        if (parseInt(cross_marquee.style.left)>(actualwidth*(-1)+8))
        cross_marquee.style.left=parseInt(cross_marquee.style.left)-copyspeed+"px"
        else
        cross_marquee.style.left=parseInt(marqueewidth)+8+"px"
        }
        else if (document.layers){
        if (ns_marquee.left>(actualwidth*(-1)+8))
        ns_marquee.left-=copyspeed
        else
        ns_marquee.left=parseInt(marqueewidth)+8
        }
        }
        if (iedom||document.layers){
        with (document){
        document.write('<table border="0" cellspacing="0" cellpadding="0"><td>')
        if (iedom){
        write('<div style="position:relative;width:'+marqueewidth+';height:'+marqueeheight+';overflow:hidden">')
        write('<div style="position:absolute;width:'+marqueewidth+';height:'+marqueeheight+';background-color:'+marqueebgcolor+'" onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed">')
        write('<div id="iemarquee" style="position:absolute;left:0px;top:0px"></div>')
        write('</div></div>')
        }
        else if (document.layers){
        write('<ilayer width='+marqueewidth+' height='+marqueeheight+' name="ns_marquee" bgColor='+marqueebgcolor+'>')
        write('<layer name="ns_marquee2" left=0 top=0 onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed"></layer>')
        write('</ilayer>')
        }
        document.write('</td></table>')
        }
        }
      </script>
    </div>
    <div class="posts grid-item" style="position: absolute; left: 70px; top: 500px; height: 388px; width: 159px;">
      <p style="margin-bottom:20px;"><img src="images/college1.jpg" width="173" height="153" alt="sfbdx" style="margin-bottom:5px;">
      ----------------------- <br>
      التعليم الالكترونى : هو خدمة تعليمية تقوم بتقديم وإدارة المقررات الدراسيه والمحتوى التعليمي والأنشطه التعليمية وتوثيق الاتصال بين الطالب والمعلم من خلال الانظمة والبرامج المصممه والموظفة لخوادم الإنترنت أو الانترنت ومن خلال بيئة للتعليم والتعلم مصممة لتناسب العناصر الفاعلة في تقديم هذا النوع من الخدمة التعليميه وتتضمن بيئة التعليم الإلكتروني انماطا متعددة للتعلم لتناسب الطرق المختلفه التى يرى بها الفرد الأشياء أو يجمع بها المعلومات ويعالجها تصنيفا وتقييما واستخداما  والتعليم التقليدى وهو عملية منظمة ومخططة يؤديها المعلم، بهدف نقل المعلومات والمهارات المختلفة للطلبة، بالإضافة لتنمية اتجاهاتهم، وأفكارهم
      </p>
    </div>
    <div class="posts grid-item" style="position: absolute; left:  1300px; top: 500px; height: 388px; width: 159px;">
      <p>&nbsp;
      <img src="images/college2.jfif" width="175" height="146" alt="hgf">مــلاحـظـــات هــامــــة :<br>  
      <hr>
      <p>أهمية المشروع  
      ويناسب التعلم الالكتروني العديد من فئات المجتمع لا التي لا تستطيع الانخراط في العملية التعليمية التقليدية بسبب ظروفها الخاصة مثل انخفاض الدخل أو عدم القدرة على الالتزام بمتلطبات المؤسسات التعليمية من حضور مستمر للمحاضرات ومخالطة الزملاء
      فئات المجتمع المختلفة الذين فآتتهم فرص العمل
      ربات البيوت : 
      الموظفون: لتطويرهم وصول مفتوح إلى المعرفة والقدرة على اعادة استخدام وتبادل المعارف المتوفرة 
      ذوي الاحتياجات الخاصه : و يهدف إلى تشجيع وخدمة الطلبة ذوي الإعاقة ليتمكنوا من استكمالِ تعليمهم الجامعي وضمان تفوقهم الدراسي والمهني.

      <p> 
      <p> <br>
    </div>


    <center>
    <div class="slideshow-container">

    <div class="mySlides fade">
    <div class="numbertext">1 / 5</div>
    <img src="https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.nytimes.com%2F2020%2F03%2F13%2Fupshot%2Fcoronavirus-online-college-classes-unprepared.html&psig=AOvVaw0ecaAvtO5_ao4QEh0pNwym&ust=1616519227333000&source=images&cd=vfe&ved=0CAIQjRxqFwoTCKjIq_6wxO8CFQAAAAAdAAAAABAD" height="400" style="width:60%">
    <div class="text">Caption Text</div>
    </div>

    <div class="mySlides fade">
    <div class="numbertext">2 / 5</div>
    <img src="صور/34.jpg" height="400" style="width:60%">
    <div class="text">Caption Two</div>
    </div>

    <div class="mySlides fade">
    <div class="numbertext">3 / 5</div>
    <img src="صور/32.jpg" height="400" style="width:60%">
    <div class="text">Caption Three</div>
    </div>

    <div class="mySlides fade">
    <div class="numbertext">4 / 5</div>
    <img src="صور/16.jpg" height="400" style="width:60%">
    <div class="text">Caption For</div>
    </div>
    <div class="mySlides fade">
    <div class="numbertext">5 / 5</div>
    <img src="صور/8.jpg" height="400" style="width:60%">
    <div class="text">Caption For</div>
    </div>

    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>

    </div>
    <br>

    <div style="text-align:center">
    <span class="dot" onclick="currentSlide(1)"></span> 
    <span class="dot" onclick="currentSlide(2)"></span> 
    <span class="dot" onclick="currentSlide(3)"></span>
    <span class="dot" onclick="currentSlide(4)"></span>   
    <span class="dot" onclick="currentSlide(5)"></span> 

    </div>





    <script>


    var slideIndex = 1;
    showSlides(slideIndex);

    // Next/previous controls
    function plusSlides(n) {
    showSlides(slideIndex += n);
    }

    // Thumbnail image controls
    function currentSlide(n) {
    showSlides(slideIndex = n);
    }

    function showSlides(n) {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    var dots = document.getElementsByClassName("dot");
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex-1].style.display = "block";
    dots[slideIndex-1].className += " active";
    } 
    </script>




    <script>
    var slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
    showSlides(slideIndex += n);
    }

    function currentSlide(n) {
    showSlides(slideIndex = n);
    }

    function showSlides(n) {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    var dots = document.getElementsByClassName("dot");
    if (n > slides.length) {slideIndex = 1}    
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
    }
    for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
    }
    </script>
    </center>



    <script>
    var slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
    showSlides(slideIndex += n);
    }

    function currentSlide(n) {
    showSlides(slideIndex = n);
    }

    function showSlides(n) {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    var dots = document.getElementsByClassName("dot");
    if (n > slides.length) {slideIndex = 1}    
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
    }
    for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
    }
    </script>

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
    <script>

    /*
    Cross browser Marquee script- (c) Dynamic Drive (www.dynamicdrive.com)
    For full source code, 100's more DHTML scripts, and Terms Of Use, visit http://www.dynamicdrive.com
    Credit MUST stay intact
    */

    //Specify the marquee's width (in pixels)
    var marqueewidth="300px"
    //Specify the marquee's height
    var marqueeheight="25px"
    //Specify the marquee's marquee speed (larger is faster 1-10)
    var marqueespeed=2
    //configure background color:
    var marqueebgcolor="#DEFDD9"
    //Pause marquee onMousever (0=no. 1=yes)?
    var pauseit=1

    //Specify the marquee's content (don't delete <nobr> tag)
    //Keep all content on ONE line, and backslash any single quotations (ie: that\'s great):

    // var marqueecontent='<nobr><font face="Arial">Thank you for visiting <a href="http://www.dynamicdrive.com">Dynamic Drive.</a> If you find this script useful, please consider linking to us by <a href="../link.htm">click here.</a> Enjoy your stay!</font></nobr>'


    ////NO NEED TO EDIT BELOW THIS LINE////////////
    marqueespeed=(document.all)? marqueespeed : Math.max(1, marqueespeed-1) //slow speed down by 1 for NS
    var copyspeed=marqueespeed
    var pausespeed=(pauseit==0)? copyspeed: 0
    var iedom=document.all||document.getElementById
    if (iedom)
    document.write('<span id="temp" style="visibility:hidden;position:absolute;top:-100px;left:-9000px">'+marqueecontent+'</span>')
    var actualwidth=''
    var cross_marquee, ns_marquee

    function populate(){
    if (iedom){
    cross_marquee=document.getElementById? document.getElementById("iemarquee") : document.all.iemarquee
    cross_marquee.style.left=parseInt(marqueewidth)+8+"px"
    cross_marquee.innerHTML=marqueecontent
    actualwidth=document.all? temp.offsetWidth : document.getElementById("temp").offsetWidth
    }
    else if (document.layers){
    ns_marquee=document.ns_marquee.document.ns_marquee2
    ns_marquee.left=parseInt(marqueewidth)+8
    ns_marquee.document.write(marqueecontent)
    ns_marquee.document.close()
    actualwidth=ns_marquee.document.width
    }
    lefttime=setInterval("scrollmarquee()",20)
    }
    window.onload=populate

    function scrollmarquee(){
    if (iedom){
    if (parseInt(cross_marquee.style.left)>(actualwidth*(-1)+8))
    cross_marquee.style.left=parseInt(cross_marquee.style.left)-copyspeed+"px"
    else
    cross_marquee.style.left=parseInt(marqueewidth)+8+"px"

    }
    else if (document.layers){
    if (ns_marquee.left>(actualwidth*(-1)+8))
    ns_marquee.left-=copyspeed
    else
    ns_marquee.left=parseInt(marqueewidth)+8
    }
    }

    if (iedom||document.layers){
    with (document){
    document.write('<table border="0" cellspacing="0" cellpadding="0"><td>')
    if (iedom){
    write('<div style="position:relative;width:'+marqueewidth+';height:'+marqueeheight+';overflow:hidden">')
    write('<div style="position:absolute;width:'+marqueewidth+';height:'+marqueeheight+';background-color:'+marqueebgcolor+'" onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed">')
    write('<div id="iemarquee" style="position:absolute;left:0px;top:0px"></div>')
    write('</div></div>')
    }
    else if (document.layers){
    write('<ilayer width='+marqueewidth+' height='+marqueeheight+' name="ns_marquee" bgColor='+marqueebgcolor+'>')
    write('<layer name="ns_marquee2" left=0 top=0 onMouseover="copyspeed=pausespeed" onMouseout="copyspeed=marqueespeed"></layer>')
    write('</ilayer>')
    }
    document.write('</td></table>')
    }
    }
    </script>
  </body>
</html>