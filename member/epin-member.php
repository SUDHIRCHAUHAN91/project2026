<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('../index.php');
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
<body>
<div class="wrapper">

<?php include('header.php')?>
<!-- Sidebar -->
<?php include('leftmenu.php')?>
<div class="main-panel">
<div class="content">
<div class="page-inner">
<div class="col-md-12" >
<div class="row">
<div class="col-md-2">
</div>
<div class="col-md-8" style="padding-right:0px; padding-left:0px;">
<div class="card">
<div class="card-header">
<div class="card-title">Transfer Epin</div>
</div>

<?php if($_REQUEST['case']=='add'){?>

<?php if($_REQUEST['f']==2){?>
<div align="center" style="color:#009900; font-size:14px; padding-bottom:5px;"><strong>Epin Transfer successfully!</strong></div>
<?php }?>
<?php if($_REQUEST['m']==1){?>
<div align="center" style="color:#FF0000; font-size:14px; padding-bottom:5px;"><strong>Please enter others User ID!</strong></div>
<?php }?>

<?php if($_REQUEST['e']==1){?>
<div align="center" style="color:#FF0000; font-size:14px; padding-bottom:5px;"><strong>Invalid User ID!</strong></div>
<?php }?>
<?php $sql="SELECT * FROM `gm_epin` WHERE `toid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `status`='A' ORDER BY `id` DESC";
$res=query($conn,$sql);
$num=numrows($res);?>
<?php if($num>0){ ?>
<form class="form" action="epin-member-process.php" method="post">
<table class="table table-head-bg-primary mt-1">
<tr>
<td align="center"><input type="text" class="form-control input-pill" id="toid" name="toid" placeholder="Enter To ID" required>
</td><td><button class="btn btn-success">Transfer Now</button>
</td>
</tr>
</table>
<?php }?>
<table class="table" width="100%">
<thead>
<tr align="center" style="background:#0033FF;color:#FFFFFF;">
<td align="center" style="background:#0033FF;color:#FFFFFF;"><?php if($num>0){ ?><strong><input type="checkbox" name="check" id="check" onClick="check_uncheck(document.form1.emp_name);" />&nbsp; Select All</strong><?php }else{ ?><strong>Sl_No.</strong><?php }?></td>
<td align="center" style="background:#0033FF;color:#FFFFFF;"><strong>Epin</strong></td>
<td align="center" style="background:#0033FF;color:#FFFFFF;"><strong>Status</strong></td>
<td align="center" style="background:#0033FF;color:#FFFFFF;"><strong>Date</strong></td>
</tr>
</thead>
<tbody>
<?php
$tname='gm_epin';
$lim=100;
$tpage='epin-member.php';
$where="WHERE `toid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `status`='A' ORDER BY `id` DESC";
include('pagination.php');

$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
?>
<tr>
<td align="center">
<input type="hidden" name="emp_name1[]" id="emp_name1" value="<?=$fetch['id']?>" />
<input type="checkbox" name="emp_name[]" id="emp_name" value="<?=$fetch['id']?>" />

</td>
<td align="center"><?=$fetch['epin']?></td>
<td align="center"><?php if($fetch['status']=='A'){?><span style="color:#009900;">Available</span><?php }else{?><span style="color:#FF0000;">Used</span><?php }?></td>
<td align="center"><?=$fetch['date']?></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="5" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>
</tbody>
</table>
</form>
</div>
<? }else{ ?>

<div class="row">
<div class="col-md-12">
<div class="card-body">
<table class="table table-head-bg-primary mt-1">
<thead>
<tr align="center">
<th>Sl_No</th>
<th>To_ID</th>
<th>Epin</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>
<tbody>
<?php
$tname='gm_epin';
$lim=100;
$tpage='epin-member.php';
$where="WHERE `userid`='".getMember($conn,$_SESSION['mid'],'userid')."' AND `toid`!='".getMember($conn,$_SESSION['mid'],'userid')."' AND `status`='A' ORDER BY `id` DESC";

include('pagination.php');
$num=numrows($result);
$i=1;
if($num>0)
{
while($fetch=fetcharray($result))
{
?>
<tr>
<td align="center"><?=$i?></td>
<td align="center"><?=$fetch['toid']?></td>
<td align="center"><?=$fetch['epin']?></td>
<td align="center"><?php if($fetch['status']=='A'){?><span style="color:#009900;">Available</span><?php }else{?><span style="color:#FF0000;">Used</span><?php }?></td>
<td align="center"><?=$fetch['date']?></td>
</tr>
<?php $i++;}}else{?>
<tr><td colspan="5" align="center" style="color:#FF0000;">No Record Found!</td></tr>
<?php }?>
</tbody>
</table>
</div>
</div></div>
<? }?>
</div>
</div>
</div>
</div>
</div>

</div>

<!-- Custom template | don't include it in your project! -->

<!-- End Custom template -->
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