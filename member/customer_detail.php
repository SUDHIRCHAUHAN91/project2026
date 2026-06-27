<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('../index.php');
}
include"setting.php";

$showdetail="";

//get agent detail    
if(isset($_SESSION["fulldata"]))
{
$fulldata = $_SESSION["fulldata"];
if(!empty($fulldata["agent"])){
$agent_array = $fulldata["agent"];
$service = $agent_array["service"];
$name = $agent_array["name"];
$remaininglimit = $agent_array["remaininglimit"];
$totallimit = $agent_array["totallimit"];
}

if(!empty($fulldata["beneficiary"])){
$beneficiary_array = $fulldata["beneficiary"];
$beneficiary_status = $beneficiary_array["status"];
$beneficiary_maxlimit = $beneficiary_array["maxlimit"];
}

$showdetail="1";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>GetMaxNow</title>
<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
<link rel="icon" href="assets/img/icon.ico" type="image/x-icon"/>

<!-- Fonts and icons -->
<script src="assets/js/plugin/webfont/webfont.min.js"></script>
<script>
WebFont.load({
google: {"families":["Open+Sans:300,400,600,700"]},
custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"], urls: ['assets/css/fonts.css']},
active: function() {
sessionStorage.fonts = true;
}
});
</script>

<!-- CSS Files -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/azzara.min.css">

<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="assets/css/demo.css">
</head>
<body style="background:#fff;">
<div class="wrapper">
<!--
Tip 1: You can change the background color of the main header using: data-background-color="blue | purple | light-blue | green | orange | red"
-->
<?php include('header.php')?>
<!-- Sidebar -->
<?php include('leftmenu.php')?>
<div class="main-panel">
<div class="content">
<div class="page-inner">

<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">

<div class="card">
<div class="card-header">
<div class="card-title">IMPS Withdrawal</div>
</div>

<div class="card-body">
<h2 align="center">Current Wallet:&nbsp;Rs.<?=getAvailableWallet($conn,getMember($conn,$_SESSION['mid'],'userid'))?></h2>  

<?php if(!empty($showdetail)){?>
<h5>Customer Mobile: <?echo $service;?></h5>
<h5>Customer Name: <?echo $name;?></h5>

<?php /*?><h5>Remaining Limit: <?echo $remaininglimit;?></h5>
<h5>Total Limit: <?echo $totallimit;?></h5><?php */?>

<?php
$userid=getMember($conn,$_SESSION['mid'],'userid');
$nospon=getNoOfActiveSponsorNew($conn,$userid);
if($nospon>0)
{

$sqlc="SELECT * FROM `gm_withdrawal_imps` WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `date`='".date('Y-m-d')."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$imps=getSettingsOnOff($conn,'imps');
if($imps=='A')
{
?>
<form name="mobileform" id="mobileform" method="post" action="transfer-payment.php">

<h4>Send Money To:</h4> 
<select name="dt_operator" id="dt_operator" required>
<option value="">Choose Beneficiary</option>
<?
if(isset($beneficiary_array))
{
foreach ($beneficiary_array as $topping) 
{
echo "<option value='$topping[beneficiaryid]'>$topping[beneficiary_name] ($topping[beneficiary_account_no]) ($topping[beneficiary_bank]) $statusimg</option>";
}
}
?>
</select>
<?php
if(!isset($beneficiary_array))
{
?>
<br/><div style="float:right;"><a href="addbeneficiary.php?service=<?echo $service;?>"><i>+ Add new beneficiary</i></a></div>
<?php }?>
<h4>Amount:</h4>
<input type="text" name="dt_amount"  id="dt_amount"  maxlength="5" required placeholder="Enter Amount" /><br/>  <br/>   
<input type="hidden" name="service"  id="service"  value="<? echo $service;?>"> 
<input type="submit" value="Send Money" style="background:#0033FF;color:#FFFFFF;border:1px solid #0000FF;height:30px;line-height:30px;border-radius:10px;cursor:pointer;" />   
</form>
<?php }else{?>
<h5 align="center" style="color:#FF0000;font-size:16px;"><strong>IMPS withdrawal not available now!</strong></h5>
<?php }?> 
<?php }else{?>
<h5 align="center" style="color:#FF0000;font-size:16px;"><strong>You can withdrawal again tomorrow. You cant place withdrawal more than one daily!</strong></h5>
<?php }?>     
<?php }else{?>
<h5 align="center" style="color:#FF0000;font-size:16px;"><strong>One active direct sponsor is mandatory for withdrawal!</strong></h5>
<?php }?>

<?php }else{ echo "Unable to fetch customer detail from API. SESSION fulldata is empty"; }?>
<p>&nbsp;</p>
<p>&nbsp;</p>

<div align="center">&nbsp;</div>
<div align="center">Importants</div>
<div align="center" style="color:#FF0000;">1. IMPS withdrawal minimum is 300.</div>
<div align="center" style="color:#FF0000;">3. One I'd one imps withdrawal request in only.</div>
<div align="center">&nbsp;</div>
<div align="center">&nbsp;</div>
</div>


</div>
</div>
</div>
</div>

</div>

<!-- Custom template | don't include it in your project! -->
<!-- End Custom template -->
</div>
</div>
<!--   Core JS Files   -->
<script src="assets/js/core/jquery.3.2.1.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>

<!-- jQuery UI -->
<script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

<!-- jQuery Scrollbar -->
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

<!-- Moment JS -->
<script src="assets/js/plugin/moment/moment.min.js"></script>

<!-- Chart JS -->
<script src="assets/js/plugin/chart.js/chart.min.js"></script>

<!-- jQuery Sparkline -->
<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

<!-- Chart Circle -->
<script src="assets/js/plugin/chart-circle/circles.min.js"></script>

<!-- Datatables -->
<script src="assets/js/plugin/datatables/datatables.min.js"></script>


<!-- Bootstrap Toggle -->
<script src="assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>

<!-- jQuery Vector Maps -->
<script src="assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
<script src="assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

<!-- Google Maps Plugin -->
<script src="assets/js/plugin/gmaps/gmaps.js"></script>

<!-- Sweet Alert -->
<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

<!-- Azzara JS -->
<script src="assets/js/ready.min.js"></script>

<!-- Azzara DEMO methods, don't include it in your project! -->
<script src="assets/js/setting-demo.js"></script>
<script src="assets/js/demo.js"></script>
</body>
</html>