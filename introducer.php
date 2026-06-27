<?php
session_start();
include('administrator/includes/function.php');
$captha=substr(md5(rand(111111,999999)),1,6);
?>

<!DOCTYPE html>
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
<script src="js/ajax.js" type="text/javascript"></script>
<script>
function getUserIDcheck(val)
{
if(val)
{
xmlhttp.open('GET','get-name.php?userid='+val);
xmlhttp.onreadystatechange=getUserIDRequest;
xmlhttp.send();
}
}
function getUserIDRequest()
{
if(xmlhttp.readyState==4)
{
if(xmlhttp.status==200)
{
var response=xmlhttp.responseText;
document.getElementById('sponname').value=response;
}
}
}
</script>
</head>

<body>
<div style="background:#000000; width:100%; min-height:30px;"></div>



<div>&nbsp;</div>


<div class="container">
<div class="col-md-12 mx-auto" >
<div class="row">
<div class="col-md-3 mx-auto" >  </div>
<div class="col-md-6 mx-auto" >
<div class="block" style="padding: 30px; border-radius: 1px; box-shadow: 0px 1px 46px -4px rgba(0, 0, 0, 0.28);background:rgba(0,255,0,0.8); border-radius: 20px 20px;">

<div align="center"><a href="index.php"><img src="images/logo.png" /></a></div>
<div>&nbsp;</div>

<h2 class="text-center" style="color:#000; padding-bottom:20px; color:#000;">REGISTRATION</h2>

<?php if($_REQUEST['msg']==4){?>
<div align="center" style="margin:0;padding:0;color:#0000FF; font-size:18px;"><strong>Your registration is successfully completed!</strong></div>
<h6 align="center" style="color:#0000FF;font-size:18px;">User ID: <?=getMember($conn,$_REQUEST['id'],'userid')?>&nbsp; Password: <?=base64_decode(getMember($conn,$_REQUEST['id'],'password'))?>&nbsp;Name: <?=getMember($conn,$_REQUEST['id'],'name')?></h6>
<?php }?>

<?php if($_REQUEST['q']==4){?>
<div align="center" style="margin:0;padding:0;color:#000066; font-size:14px;"><strong>Invalid/Inactive Sponsor ID !</strong></div>
<?php }?>

<?php if($_REQUEST['e']==1){?><p align="center" style="color:#FF0000;">Phone number or email ID  already used!</p><?php }?>
<?php if($_REQUEST['e']==2){?><p align="center" style="color:#FF0000;">Security code does not match!</p><?php }?>

<?php if($_REQUEST['e']==4){?>
<div style="min-height:40px;">
<div align="center" style="margin:0;padding:0;color:#00CC00; font-size:18px;"><strong>Your Registration Successfully completed!</strong></div>
<div align="center" style="color:#003366; font-size:24px;">User ID: <?=$_REQUEST['uid']?></div>
</div>
<?php }?>
<form name="form1" action="registration-process.php?case=introducer" method="post">
<input type="hidden" name="security" id="security" value="<?=$captha?>" />
<div class="form-group">
<input type="text" class="form-control" placeholder="Sponsor ID" name="sponsor" style="height:42px" id="sponsor" required onKeyUp="getUserIDcheck(this.value);" onBlur="getUserIDcheck(this.value);" value="<?=trim($_REQUEST['intr'])?>"  />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control"  placeholder="Sponsor Name" style="height:42px" name="sponname" id="sponname" readonly value="<?=getMemberUserID($conn,trim($_REQUEST['intr']),'name')?>" />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control" placeholder="Name" name="name" style="height:42px" id="name" required />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control" placeholder="Phone No" name="phone" style="height:42px" id="phone" pattern="[6789][0-9]{9}" required maxlength="10" />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control" placeholder="Pan Card" name="pancard" style="height:42px" id="pancard" pattern="[A-Za-z]{5}\d{4}[A-Za-z]{1}" maxlength="12" />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control" placeholder="Aadhar No" name="aadhar" style="height:42px" id="aadhar" pattern="[0-9]{12}" maxlength="12" />
</div>

<div class="form-group" style="color:#000000;">
<input type="text" class="form-control" id="captcha" name="captcha" placeholder="Enter Captcha" style="height:42px" required autocomplete="off" />
</div>

<div class="form-group">
<div class="col-md-4 col-xs-12 text-xs-center text-md-left" style="margin-left:0px;"><div style="height:40px;width:100px;line-height:30px;font-size:24px;color:#000000; border:3px solid #00CC33; border-radius:5px; background:#00CC66;" align="center"><?=$captha?></div>
</div>
</div>

<div align="center"><input type="submit" class="btn btn-primary p-3 px-xl-5 py-xl-1" style="width:100%;" value="Registration Now" /></div>
<div align="center">&nbsp;</div>
<p class="mt-20" style="text-align:center; color:#000;">Already have an account ?<a href="login.php" style="color:#000;"> Login</a></p>
</form>

</div>
</div>
</div>
</div>

</div>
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