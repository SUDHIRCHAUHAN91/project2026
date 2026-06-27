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
<div class="card-title">Payment Notification</div>
</div>
<div class="card-body">
<?php  
$secretkey = "4536cafc843403ae58b48e7c1b8b74fe37b55aa4";
$orderId = $_POST["orderId"];
$orderAmount = $_POST["orderAmount"];
$referenceId = $_POST["referenceId"];
$txStatus = $_POST["txStatus"];
$paymentMode = $_POST["paymentMode"];
$txMsg = $_POST["txMsg"];
$txTime = $_POST["txTime"];
$signature = $_POST["signature"];
$data = $orderId.$orderAmount.$referenceId.$txStatus.$paymentMode.$txMsg.$txTime;
$hash_hmac = hash_hmac('sha256', $data, $secretkey, true) ;
$computedSignature = base64_encode($hash_hmac);
if ($signature == $computedSignature) {
if($txStatus=='SUCCESS')
{
$sql="UPDATE `gm_deposit_upi` SET `status`='C' WHERE `orderid`='".$orderId."' AND `amount`='".$orderAmount."'";
$res=query($conn,$sql);
}
?>
<div class="container"> 
<div class="panel panel-success">
<div class="panel-heading" align="center"><h2 style="color:#009900;">Signature Verification Successful</h2></div>
<div class="panel-body">
<!-- <div class="container"> -->
<table class="table table-hover">
<tbody>
<tr>
<td>Order ID</td>
<td><?php echo $orderId; ?></td>
</tr>
<tr>
<td>Order Amount</td>
<td><?php echo $orderAmount; ?></td>
</tr>
<tr>
<td>Reference ID</td>
<td><?php echo $referenceId; ?></td>
</tr>
<tr>
<td>Transaction Status</td>
<td><?php echo $txStatus; ?></td>
</tr>
<tr>
<td>Payment Mode </td>
<td><?php echo $paymentMode; ?></td>
</tr>
<tr>
<td>Message</td>
<td><?php echo $txMsg; ?></td>
</tr>
<tr>
<td>Transaction Time</td>
<td><?php echo $txTime; ?></td>
</tr>
</tbody>
</table>
<!-- </div> -->

</div>
</div>
</div>
<?php   
}else{
?>
<div class="container"> 
<div class="panel panel-danger">
<div class="panel-heading">Signature Verification failed</div>
<div class="panel-body">
<!-- <div class="container"> -->
<table class="table table-hover">
<tbody>
<tr>
<td>Order ID</td>
<td><?php echo $orderId; ?></td>
</tr>
<tr>
<td>Order Amount</td>
<td><?php echo $orderAmount; ?></td>
</tr>
<tr>
<td>Reference ID</td>
<td><?php echo $referenceId; ?></td>
</tr>
<tr>
<td>Transaction Status</td>
<td><?php echo $txStatus; ?></td>
</tr>
<tr>
<td>Payment Mode </td>
<td><?php echo $paymentMode; ?></td>
</tr>
<tr>
<td>Message</td>
<td><?php echo $txMsg; ?></td>
</tr>
<tr>
<td>Transaction Time</td>
<td><?php echo $txTime; ?></td>
</tr>
</tbody>
</table>
<!-- </div> -->
</div>	
</div>	
</div>
<?php }	?>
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