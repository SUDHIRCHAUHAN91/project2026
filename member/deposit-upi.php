<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('../index.php');
}
$userid=getMember($conn,$_SESSION['mid'],'userid');
if(getMember($conn,$_SESSION['mid'],'email'))
{
$email=getMember($conn,$_SESSION['mid'],'email');
}else{
$email='payment@miltonway.gov.in';
}
$left=2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>skywayline </title>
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
<?php
if($_REQUEST['case']=='add')
{
?>
<div class="card">
<div class="card-header">
<div class="card-title">Deposit  UPI</div>
</div>
<div class="card-body">

<?php if($_REQUEST['p']==1){?>
<div align="center" style="margin:0;padding:0;color:#FF0000; font-size:16px;"><strong>User already exist!</strong></div>
<?php }?> 

<?php if($_REQUEST['s']==1){?>
<div align="center" style="margin:0;padding:0;color:#00CC00; font-size:16px;"><strong>Your payment request has been sent for approval.</strong></div>
<?php }?>

<form class="form" action="request.php" method="post" enctype="multipart/form-data">
<input type="hidden" class="form-control" name="appId" placeholder="" value="65764cd6fe79a25275cd0acd546756"/>
<input type="hidden" class="form-control" name="orderId" value="<?=rand(111111111,999999999)?>"/>
<input type="hidden" class="form-control" name="orderCurrency" value="INR" placeholder="Enter Currency here (Ex. INR)"/>

<input type="hidden" class="form-control" name="customerName" value="<?=getMember($conn,$_SESSION['mid'],'name')?>"/>
<input type="hidden" class="form-control" name="customerPhone" value="<?=getMember($conn,$_SESSION['mid'],'phone')?>"/>
<input type="hidden" class="form-control" name="customerEmail" value="<?=$email?>"/>
<input type="hidden" class="form-control" name="returnUrl" value="https://miltonway.org.in/member/return.php"/>
<input type="hidden" class="form-control" name="notifyUrl" value="https://miltonway.org.in/member/notify.php"/>


<div class="col-md-8">
<div class="form-group form-group-default">
<label>Deposit Amount<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="orderAmount" placeholder="Deposit Amount" value="" required />
</div>
</div>

<div class="col-md-8">
<div class="form-group form-group-default">
<label>Remarks<span style="color:#CC0000;">*</span></label>
<input type="text" class="form-control" name="orderNote" placeholder="Remarks" value="" required />
</div>
</div>
 
<div class="row mt-3">
<div class="col-md-12">
<div class="text-left mt-3 mb-3">&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-success">Deposit Now</button>
</div>
</div>
</div>
</form>

</div>

</div>
<?php }else{?>
<div class="card">
<div class="card-header">
<div class="card-title">View Depsot UPI Statement</div>
</div>
<div class="card-body" style="overflow:auto;background:#FFFFFF;">

<table class="table table-head-bg-primary mt-1">
<thead>
<tr align="center">
<th align="center">Sl_No</th>
<th align="center">Order_ID</th>
<th align="center">Amount</th>
<th align="center">Remarks</th>
<th align="center">Status</th>
<th align="center">Date</th>
</tr>
</thead>
<tbody>
<?php
$tname='gm_deposit_upi';
$lim=100;
$tpage='deposit-upi.php';
$where="WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `status`='C' ORDER BY `id` DESC";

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
<td align="center"><?=$fetch['orderid']?></td>
<td align="center"><?=$fetch['amount']?></td>
<td align="center"><?=$fetch['remarks']?></td>
<td align="center"><?php if($fetch['status']=='C'){?><a style="color:#009900;">Success</a><?php }else{?><a style="color:#FF0000;">Failure</a><?php }?></td>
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
<?php }?>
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