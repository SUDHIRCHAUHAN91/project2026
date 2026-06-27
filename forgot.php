<?php
include('administrator/includes/function.php');
?>

<!DOCTYPE html>
<!--
 * A Design by GraphBerry
 * Author: GraphBerry
 * Author URL: http://graphberry.com
 * License: http://graphberry.com/pages/license
-->
<html lang="en">
    
    <head>
        <meta charset=utf-8>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>GetMax-Now</title>
        <!-- Load Roboto font -->
        <link href='http://fonts.googleapis.com/css?family=Roboto:400,300,700&amp;subset=latin,latin-ext' rel='stylesheet' type='text/css'>
        <!-- Load css styles -->
        <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
        <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css" />
        <link rel="stylesheet" type="text/css" href="css/style.css" />
        <link rel="stylesheet" type="text/css" href="css/pluton.css" />
        <!--[if IE 7]>
            <link rel="stylesheet" type="text/css" href="css/pluton-ie7.css" />
        <![endif]-->
        <link rel="stylesheet" type="text/css" href="css/jquery.cslider.css" />
        <link rel="stylesheet" type="text/css" href="css/jquery.bxslider.css" />
        <link rel="stylesheet" type="text/css" href="css/animate.css" />
        <!-- Fav and touch icons -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/apple-touch-icon-72.png">
        <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57.png">
        <link rel="shortcut icon" href="images/ico/favicon.ico">
    </head>
    
    <body >
        <div style="background:#000000; width:100%; min-height:30px;"></div>
     
      
	  
	  	<div>&nbsp;</div>


<div class="container">
<div class="col-md-12 mx-auto" >
<div class="row">
<div class="col-md-3 mx-auto" > </div>

<div class="col-md-6 mx-auto" >
<div class="block" style="padding: 30px; border-radius: 1px; box-shadow: 0px 1px 46px -4px rgba(0, 0, 0, 0.28); background:rgba(0,255,255,0.8); border-radius: 20px 20px;">
<div align="center"><a href="index.php"><img src="images/logo.png" /></a></div>
<div>&nbsp;</div>

<?php if($_REQUEST['m']==2){?><h2 style="font-size:15px;  color:#FF0000; padding-bottom:5px;" align="center"><strong>Invalid Phone or User ID!</strong></h2><?php }?>
<?php if($_REQUEST['m']==1){?><h2 style="font-size:15px;  color:#009933; padding-bottom:5px;" align="center"><strong>Your password has been sent!</strong></h2><?php }?>

<h2 class="text-center" style="color:#000;">Forgot Password </h2>

<form name="form1" class="text-left clearfix " action="forgot-process.php" method="post">
<div class="form-group" style="padding-top:10px;">
<input type="text" class="form-control" name="userid" id="userid" style="height:42px"  placeholder="User ID" required />
</div>
<div class="form-group">
<input type="number" class="form-control" name="phone" id="phone" style="height:42px" placeholder="Enter Phone" required />
</div>
<div align="center"><button type="submit" class="btn btn-primary p-3 px-xl-5 py-xl-3">Submit</button></div>
</form>
<div align="center">&nbsp;</div>
<p class="mt-20" style="text-align:center; color:#000;">Do you have an account? <a href="login.php" style="color:#000;">Sign In</a></p>
</div>
</div>
</div>
</div>
</div>
<div>&nbsp;</div>
	  
	  <div>&nbsp;</div>
       
        <!-- Footer section start -->
        <?php include('footer.php')?>
        <!-- Footer section end -->
        <!-- ScrollUp button start -->
        <div class="scrollup">
            <a href="#">
                <i class="icon-up-open"></i>
            </a>
        </div>
        <!-- ScrollUp button end -->
        <!-- Include javascript -->
        <script src="js/jquery.js"></script>
        <script type="text/javascript" src="js/jquery.mixitup.js"></script>
        <script type="text/javascript" src="js/bootstrap.js"></script>
        <script type="text/javascript" src="js/modernizr.custom.js"></script>
        <script type="text/javascript" src="js/jquery.bxslider.js"></script>
        <script type="text/javascript" src="js/jquery.cslider.js"></script>
        <script type="text/javascript" src="js/jquery.placeholder.js"></script>
        <script type="text/javascript" src="js/jquery.inview.js"></script>
        <!-- Load google maps api and call initializeMap function defined in app.js -->
        <script async="" defer="" type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false&callback=initializeMap"></script>
        <!-- css3-mediaqueries.js for IE8 or older -->
        <!--[if lt IE 9]>
            <script src="js/respond.min.js"></script>
        <![endif]-->
        <script type="text/javascript" src="js/app.js"></script>
    </body>
</html>