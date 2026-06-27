<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

include"setting.php";

if($_POST['dt_amount']>0)
{
$sqlc="SELECT * FROM `gm_withdrawal_imps` WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `date`='".date('Y-m-d')."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$userid=getMember($conn,$_SESSION['mid'],'userid');

$avabal=getAvailableWallet($conn,$userid);
if($avabal>=trim($_POST['dt_amount']))
{
$min=getSettingsWithdrawal($conn,'minimum');
$max=getSettingsWithdrawal($conn,'maximum');
if(trim($_POST['dt_amount'])>=$min && trim($_POST['dt_amount'])<=$max)
{
$amt=trim($_POST['dt_amount']);

if(isset($_POST["dt_operator"])){
$dt_operator=$_POST["dt_operator"];
}
if(empty($dt_operator)){
echo "Beneficiary is empty.";
exit;
}
if(isset($_POST["dt_amount"])){
$service=getSettingsWithdrawal($conn,'admin');
$tds=getSettingsWithdrawal($conn,'tds');
$imps=getSettingsWithdrawal($conn,'imps');

$tdsamt=(trim($_POST['dt_amount']) * $tds)/100;
$adminamt=(trim($_POST['dt_amount']) * $service)/100;

$payout=(trim($_POST['dt_amount'])-($tdsamt+$adminamt+$imps));

$dt_amount=$payout;
}
if(empty($dt_amount)){
echo "Amount is empty.";
exit;
}
if(isset($_POST["service"])){
$service=$_POST["service"];
}
if(empty($service)){
echo "Customer mobile number is empty.";
exit;
}


//generating unique random order id
$myorderid= substr(number_format(time() * rand(),0,'',''),0,8);
if(empty($myorderid)){
echo "Client order ID not generated.";
exit;
}

$ch = curl_init();
$timeout = 61;
$myurl = "https://jolosoft.com/dmr/cdmr_transfer.php?mode=$mode&key=$key&service=$service&beneficiaryid=$dt_operator&orderid=$myorderid&amount=$dt_amount";
curl_setopt ($ch, CURLOPT_URL, $myurl);
curl_setopt ($ch, CURLOPT_HEADER, 0);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
$file_contents = curl_exec($ch);
$curl_error = curl_errno($ch);
curl_close($ch);
echo "API RESPONSE: <br/> $file_contents";

if(!empty($file_contents)){
$jsondata = json_decode($file_contents, true);
$countxx = count($jsondata);    
}else{
$countxx="0";//fake    
}
if($countxx > 2)
{
//success
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
$operatorid = $jsondata['bankid'];
$tracker = $jsondata['txid'];
$actualname=$jsondata['beneficiary_name'];
if(empty($operatorid)){
$operatorid="0";	
}
}else{
//failed
$rcstatus = $jsondata['status'];
$errormsg = $jsondata['error'];
}

if($rcstatus=='SUCCESS'){

$sql1="INSERT INTO `gm_withdrawal_imps` (`userid`,`request`,`tds`,`admin`,`imps`,`payout`,`rcstatus`,`errormsg`,`operatorid`,`tracker`,`actualname`,`date`) VALUES('".getMember($conn,$_SESSION['mid'],'userid')."','".mysqli_real_escape_string($conn,$_POST['dt_amount'])."','".$tdsamt."','".$adminamt."','".$imps."','".$payout."','".$rcstatus."','".$errormsg."','".$operatorid."','".$tracker."','".$actualname."','".date('Y-m-d')."')";
$res1=query($conn,$sql1);

$message="<br/><br/>Status: $rcstatus <br/>Bank IMPS RRN: $operatorid <br/> JoloSOFT Order ID: $tracker <br/> My Order ID: $myorderid";
}

if($rcstatus=='FAILED'){
$message="<br/><br/>Status: $rcstatus <br/> My Order ID: $myorderid <br/> Failed Reason: $errormsg";
}

}else{
$message="Minimum & Maximum withdrawal amount is ".getSettingsWithdrawal($conn,'minimum').'  & '.getSettingsWithdrawal($conn,'maximum');
}
}else{
$message="Insufficient balance";
}
}else{
$message="You can withdrawal again tomorrow. You cant place withdrawal more than one daily!";
}
}else{
$message="Invalid Amount!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>skywayline </title>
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

<h3 align="center"><?=$message?></h3>

<div style="float:left;"><a href="checkmobile.php?number=<?php echo $service;?>"><i>Go Back</i></a></div>
<p>&nbsp;</p>
<p>&nbsp;</p>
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