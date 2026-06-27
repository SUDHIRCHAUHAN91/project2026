<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('../index.php');
}
$userid=getMember($conn,$_SESSION['mid'],'userid');
$paystatus=getMember($conn,$_SESSION['mid'],'paystatus');

include('calculate-single-leg.php');
include('calculate-roi-release.php');
include('calculate-lifetime-reward.php');
include('calculate-royalty-income.php');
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

<style>
.graph_content {
display: none;
position: fixed;
top: 5%;
left: 10%;
width: 80%;
height: 90%;
z-index: 9999;
background-color:#FFFFFF;
overflow:auto;

}
.black_overlay {
display: none;
position: fixed;
top: 0%;
left: 0%;
width: 100%;
height: 100%;
background-color: #000000;
z-index: 9998;
-moz-opacity: 0.9;
opacity: 0.9;
filter: alpha(opacity=50);
}
.box{background:url(images/jlk.png) no-repeat;
z-index:9999;
}
</style>
<script type="text/javascript" src="assets/js/ajax.js"></script>
<script type="text/javascript">
function getPopup()
{
document.getElementById('popup1').style.display='inline';
document.getElementById('popup2').style.display='inline';
}
function popupBox()
{
document.getElementById('popup1').style.display='inline';
document.getElementById('popup2').style.display='inline';
}
function closeBox()
{
document.getElementById('popup1').style.display='none';
document.getElementById('popup2').style.display='none';
}
</script>
</head>
<body style="background:#fff; min-height:720px;">
<div class="wrapper">
<?php include('header.php')?>
<!-- Sidebar -->
<?php include('leftmenu.php')?>
<!-- End Sidebar -->

<div class="main-panel">
<div class="content">
<div class="page-inner">
<?php
$paystatus=getMember($conn,$_SESSION['mid'],'paystatus');
if($paystatus=='I')
{
?>
<h3 align="center" style="color:#FF0000; font-size:18px;color:#FF0000;"><br /><a href="activation.php">Click here</a> to activate your account!</h3>
<?php }?>
<?php if($_REQUEST['m']==1){?><p align="center" style="color:#009900; padding-bottom:8px; font-size:16px;"><strong>Your account is successfully activated!</strong></p><?php }?>
<div>&nbsp;</div>
<?php
$sqlc="SELECT * FROM `gm_announcement` ORDER BY `id` DESC LIMIT 1";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc>0)
{
$fetchc=fetcharray($resc);
?>
<div class="row">
<div align="center" style="background:#2d132c;color:#FFF;padding:10px;border-radius:10px;margin:0 10px;width:100%;font-size:18px;">

<marquee behavior="scroll" scrollamount="3"><?=stripslashes($fetchc['announcement'])?></marquee>

</div>
<div>&nbsp;</div>
</div>
<?php }?>

<div class="row">
<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-primary bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">User ID</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=$userid?>&nbsp;<?php if($paystatus=='A'){?><span style="color:#009900;background:#FFFFFF;padding:3px 5px;border-radius:10px; font-size:10px;">Active</span><?php }else{?><span style="color:#FF0000;background:#FFFFFF;padding:3px 5px;border-radius:10px; font-size:10px;">Pending</span><?php }?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<?php if(getMember($conn,$_SESSION['mid'],'sponsor')){?>
<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body"  style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-info bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Sponsor ID</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getMember($conn,$_SESSION['mid'],'sponsor')?></h4>
</div>
</div>
</div>
</div>
</div>
</div>
<?php }?>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-success bubble-shadow-small">
<i class="far fa-chart-bar"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Direct Bonus</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getDirectBonusMember($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Level Bonus</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getLevelBonus($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-primary bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Fund Bonus</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getFundBonus($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-primary bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Royalty Bonus</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getRoyaltyBonus($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-primary bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Total Bonus</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=geTotalCommission($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-info bubble-shadow-small">
<i class="fas fa-users"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Pending Withdrawal</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getPendingWithdrawalMember($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-success bubble-shadow-small">
<i class="far fa-chart-bar"></i>
</div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Approved Withdrawal</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getApprovedWithdrawalMember($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Current Earning Wallet</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getAvailableWallet($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">Current Fund Wallet</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getAvailableFund($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">My Active Downline</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getActiveDownlineNew($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">LifeTime Achieved</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?php if(getMemberReward($conn,$userid)){?><?=getMemberReward($conn,$userid)?><?php }else{echo 'Nill';}?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">My Direct Active</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getDirectActive($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="col-sm-6 col-md-3">
<div class="card card-stats card-round">
<div class="card-body" style=" background:#8cba51;border-radius:10px;">
<div class="row align-items-center">
<div class="col-icon">
<div class="icon-big text-center icon-secondary bubble-shadow-small">
<i class="far fa-check-circle"></i></div>
</div>
<div class="col col-stats ml-3 ml-sm-0">
<div class="numbers">
<p class="card-category" style="color:#fff; font-size:14px;">My Direct Inactive</p>
<h4 class="card-title" style="font-size:14px; color:#FFFFFF;"><?=getDirectInactive($conn,$userid)?></h4>
</div>
</div>
</div>
</div>
</div>
</div>

</div>


<p>&nbsp;</p>
<div class="row">
<div class="col-md-4">
<div class="card" style="border:1px solid #666666;background:#FFFFFF;">
<h5 align="center" style=" background:#8cba51; height:25px; color:#FFFFFF;font-size:18px;"><strong>Referral Link</strong></h5>
<div class="card-body">
<div align="center">
<img src="https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=http://getmaxnow.com/introducer.php?intr=<?=$userid?>&choe=UTF-8" title="Milton Way" />
</div>
<h5 align="center" id="p1">http://getmaxnow.com/introducer.php?intr=<?=$userid?></h5>
<div align="center"><button onClick="copyToClipboard('#p1')" id="cpbutton" class="btn btn-primary">Copy Link</button></div>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card" style="border:1px solid #666666;">
<h5 align="center" style="background:#2d132c; height:25px; color:#FFFFFF;font-size:18px;"><strong>Reward Achievement</strong></h5>
<div class="card-body" style="height:320px;padding:2px;">
<marquee behavior="scroll" direction="up" style="height:300px;" scrollamount="2">
<table width="98%" align="center" border="1">
<?php
$sqlb="SELECT * FROM `gm_member_reward` ORDER BY `id`";
$resb=query($conn,$sqlb);
$numb=numrows($resb);
if($numb>0)
{
while($fetchb=fetcharray($resb))
{
?>
<tr style="background:#FFFFFF;color:#000;height:30px;"><td align="center"><?=$fetchb['userid']?></td><td align="center"><?=getFromUserID($conn,$fetchb['userid'],'name')?></td><td align="center"><?=$fetchb['giftcard']?></td></tr>
<?php }}?>
</table>
</marquee>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card" style="border:1px solid #666666;">
<h5 align="center" style=" background:#8cba51; height:25px; color:#FFFFFF;font-size:18px;"><strong>Royalty Achievement</strong></h5>
<div class="card-body" style="height:320px;padding:2px;">
<marquee behavior="scroll" direction="up" style="height:300px;" scrollamount="3">
<table width="98%" align="center" border="1">
<?php
$sqlr="SELECT * FROM `gm_member_royalty` ORDER BY `id`";
$resr=query($conn,$sqlr);
$numr=numrows($resr);
if($numr>0)
{
while($fetchr=fetcharray($resr))
{
?>
<tr style="background:#FFFFFF;color:#000;height:30px;"><td align="center"><?=$fetchr['userid']?></td><td align="center"><?=getFromUserID($conn,$fetchr['userid'],'name')?></td><td align="center"><?=$fetchr['percentage']?> %</td></tr>
<?php }}?>
</table>
</marquee>


</div>
</div>
</div>

</div>

</div>
</div>
</div>

</div>

<script>
function copyToClipboard(element) {
var $temp = $("<input>");
$("body").append($temp);
$temp.val($(element).text()).select();
document.execCommand("copy");
$temp.remove();
document.getElementById('cpbutton').innerHTML='COPIED';
}
</script>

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