<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('../index.php');
}
$userid=getMember($conn,$_SESSION['mid'],'userid');
$left=2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>GetMaxNow</title>
<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
<!--<link rel="icon" href="assets/img/icon.ico" type="image/x-icon"/>-->

<!-- Fonts and icons -->
<script src="assets/js/plugin/webfont/webfont.min.js"></script>
<script src="js/ajax.js"></script>
<script>
WebFont.load({
google: {"families":["Open+Sans:300,400,600,700"]},
custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"], urls: ['assets/css/fonts.css']},
active: function() {
sessionStorage.fonts = true;
}
});
</script>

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
document.getElementById('sponname').innerHTML=response;
}
}
}
</script>

<!-- CSS Files -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/azzara.min.css">
<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="assets/css/demo.css">
</head>
<body>
<div class="wrapper">
<!--
Tip 1: You can change the background color of the main header using: data-background-color="blue | purple | light-blue | green | orange | red"
-->
<?php include('header.php')?>

<!-- Sidebar -->
<?php include('leftmenu.php')?>
<!-- End Sidebar -->
<div class="main-panel">
<div class="content">
<div class="page-inner">

<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">

<div class="card">
<div class="card-header">
<div class="card-title">Re Topup</div>
</div>
<div class="card-body" style="overflow:auto;">
<?php if($_REQUEST['case']=='add'){?>

<?php if($_REQUEST['e']==4){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Invalid User ID!</strong></div><?php }?> 
<?php if($_REQUEST['e']==2){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Level is already upgraded!</strong></div><?php }?> 
<?php if($_REQUEST['e']==3){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Previous level is not upgraded yet. Upgrade previous level first!</strong></div><?php }?>
<?php if($_REQUEST['e']==1){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Insufficient wallet balance!</strong></div><?php }?> 
<?php if($_REQUEST['s']==1){?><div align="center" style="margin:0;padding:0;color:#00CC00; font-size:16px;"><strong>You have successfully upgraded level!</strong></div><?php }?>

<h2 align="center">Re Top Up Wallet: <?=getAvailableRetopup($conn,$userid)?></h2>
<form class="form" action="retopup-process.php" method="post" enctype="multipart/form-data">

<div class="col-md-8">
<div class="form-group form-group-default">
<label>User ID<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="userid" placeholder="User ID" id="userid" value="" required onKeyUp="getUserIDcheck(this.value);" onBlur="getUserIDcheck(this.value);" />&nbsp;&nbsp;<span id="sponname" style="color:#FF0000;"></span>
</div>
</div>

<div class="col-md-8">
<div class="form-group form-group-default">
<label>Level<span style="color:#CC0000;">*</span></label>
<select class="form-control" name="level" id="level" required>
<option value="">Select Re Topup Amount</option>
<?php
$sql="SELECT * FROM `gm_settings_withdraw_limit` ORDER BY `id`";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
while($fetch=fetcharray($res))
{
?>
<option value="<?=$fetch['id']?>"><?=$fetch['topup']?></option>
<?php }}?>
</select>
</div>
</div>

<div class="row mt-3">
<div class="col-md-12">
<div class="text-left mt-3 mb-3">&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-success">Re Topup Now</button>
</div>
</div>
</div>
</form>
<?php }else{?>
<table class="table table-head-bg-primary mt-0">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">Re_TopUp_User_ID</th>
<th align="center">Re_Topup_Amount</th>
<th align="center">Date</th>
</tr>
</thead>
<tbody>
<?php
$tname='gm_member_retopup';
$lim=100;
$tpage='retopup.php';
$where="WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' ORDER BY `id` DESC";

include('pagination.php');
$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
?>
<tr>
<td align="center"><?=$i?></th>
<td align="center"><?=$fetch['toid']?></td>
<td align="center"><?=$fetch['retopup']?></td>
<td align="center"><?=$fetch['date']?></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="4" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>
</tbody>
</table>

<div align="center"><?=$pagination?></div>

<?php }?>

</div>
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
<!-- Moment JS -->
<script src="assets/js/plugin/moment/moment.min.js"></script><!-- DateTimePicker -->
<script src="assets/js/plugin/datepicker/bootstrap-datetimepicker.min.js"></script>
<!-- Bootstrap Toggle -->
<script src="assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>
<!-- jQuery Scrollbar -->
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<!-- Azzara JS -->
<script src="assets/js/ready.min.js"></script>
<!-- Azzara DEMO methods, don't include it in your project! -->
<script src="assets/js/setting-demo.js"></script>
<script>
$('#datepicker').datetimepicker({
format: 'MM/DD/YYYY',
});
</script>
</body>
</html>