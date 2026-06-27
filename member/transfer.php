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

<?php include('header.php')?>

<!-- Sidebar -->
<?php include('leftmenu.php')?>
<!-- End Sidebar -->
<div class="main-panel">
<div class="content">
<div class="page-inner">
<?php if($_REQUEST['case']=='add'){?>
<div class="row">
<div class="col-md-2"></div>
<div class="col-md-8">

<div class="card">
<div class="card-header">
<div class="card-title">Transfer Re Topup Wallet</div>
</div>
<div class="card-body">

<?php if($_REQUEST['e']==1){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Invalid User ID!</strong></div><?php }?>
<?php if($_REQUEST['e']==2){?><div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>Insufficient balance!</strong></div><?php }?>
<?php if($_REQUEST['e']==3){?><p align="center" style="color:#FF0000; padding-bottom:8px;">Amount must be greater than 0!</p><?php }?>
<?php if($_REQUEST['e']==4){?><p align="center" style="color:#FF0000; padding-bottom:8px;">You cant transfer in your account!</p><?php }?>
<?php if($_REQUEST['m']==1){?><div align="center" style="margin:0;padding:0;color:#00CC00; font-size:16px;"><strong>Your payment succesfully sent to member!</strong></div><?php }?>

<h4 class="form-section" style="color:#000000;" align="center"><i class="icon-wallet"></i>Re Top Up Wallet:&nbsp;Rs.<?=getAvailableRetopup($conn,$userid)?></h4>

<form class="form" action="transfer-process.php" method="post" enctype="multipart/form-data">
<div class="col-md-8">
<div class="form-group form-group-default">
<label>User ID<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="userid" placeholder="User ID" id="userid" value="" required onKeyUp="getUserIDcheck(this.value);" onBlur="getUserIDcheck(this.value);" />&nbsp;&nbsp;<span id="sponname" style="color:#FF0000;"></span>
</div>
</div>

<div class="col-md-8">
<div class="form-group form-group-default">
<label>Amount<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="amount" placeholder="Amount" value="" required>
</div>
</div>

<div class="col-md-8">
<div class="form-group form-group-default">
<label>Remarks<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="remarks" placeholder="Remarks" id="remarks" value="" required />
</div>
</div>

<div class="row mt-3">
<div class="col-md-12">
<div class="text-left mt-3 mb-3">&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-success">Send Now</button>
</div>
</div>
</div>
</form>
</div>

</div>
</div>

</div>
<?php }else{?>
<div class="row">

<div class="col-md-12">

<div class="card">
<div class="card-header">
<div class="card-title">Re TopUp Transfer Statement</div>
</div>
<div class="card-body" style="overflow:auto;">

<table class="table table-head-bg-primary mt-1">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">To_ID</th>
<th align="center">Name</th>
<th align="center">Transfer</th>
<th align="center">Remarks</th>
<th align="center">Date</th>
</tr>
</thead>
<tbody>
<?php
$tname='gm_transfer_retoup_others';
$lim=100;
$tpage='transfer.php';
$where="WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' ORDER BY `id` DESC";

include('pagination.php');
$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
if($i%2==0){$class='class1';}else{$class='class2';}
?>
<tr class="<?=$class?>">
<td align="center"><?=$i?></th>
<td align="center"><?=$fetch['toid']?></td>
<td align="center"><?=getMemberUserid($conn,$fetch['toid'],'name')?></td>
<td align="center"><?=$fetch['total']?></td>
<td align="center"><?=stripslashes($fetch['remarks'])?></td>
<td align="center"><?=$fetch['date']?></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="6" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>

</tbody>
</table>
<div align="center"><?=$pagination?></div>
</div>

<div class="card-header">
<div class="card-title">Re TopUp Received Statement</div>
</div>
<div class="card-body" style="overflow:auto;">

<table class="table table-head-bg-primary mt-1">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">From_iD</th>
<th align="center">Name</th>
<th align="center">Transfer</th>
<th align="center">Remarks</th>
<th align="center">Date</th>
</tr>
</thead>
<tbody>
<?php
$tname='gm_transfer_retoup_others';
$lim=100;
$tpage='transfer.php';
$where="WHERE `toid`='".getMember($conn,$_SESSION['mid'],'userid')."' ORDER BY `id` DESC";

include('pagination.php');
$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
if($i%2==0){$class='class1';}else{$class='class2';}
?>
<tr class="<?=$class?>">
<td align="center"><?=$i?></th>
<td align="center"><?=$fetch['userid']?></td>
<td align="center"><?=getMemberUserid($conn,$fetch['userid'],'name')?></td>
<td align="center"><?=$fetch['total']?></td>
<td align="center"><?=stripslashes($fetch['remarks'])?></td>
<td align="center"><?=$fetch['date']?></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="6" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>
</tbody>
</table>
<div align="center"><?=$pagination?></div>
</div>

</div>
</div>
</div>
<?php }?>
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