<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
if($_REQUEST['case']=='add')
{
$userid='GM'.rand(1111111,9999999);
$packageamt=getPackage($conn,$_POST['package'],'amount');

$sql="INSERT INTO `gm_member` (`userid`,`name`,`email`,`phone`,`password`,`address`,`date`,`bname`,`branch`,`accname`,`accno`,`ifscode`,`pancard`,`status`,`paystatus`,`approved`,`aadhar`) VALUES('".$userid."','".trim(mysqli_real_escape_string($conn,$_POST['name']))."','".trim(mysqli_real_escape_string($conn,$_POST['email']))."','".trim(mysqli_real_escape_string($conn,$_POST['phone']))."','".base64_encode(trim(mysqli_real_escape_string($conn,$_POST['password'])))."','".trim(mysqli_real_escape_string($conn,$_POST['address']))."','".date('Y-m-d')."','".trim(mysqli_real_escape_string($conn,$_POST['bname']))."','".mysqli_real_escape_string($conn,$_POST['branch'])."','".trim(mysqli_real_escape_string($conn,$_POST['accname']))."','".trim(mysqli_real_escape_string($conn,$_POST['accno']))."','".trim(mysqli_real_escape_string($conn,$_POST['ifscode']))."','".trim(mysqli_real_escape_string($conn,$_POST['pancard']))."','A','A','".date('Y-m-d')."','".trim(mysqli_real_escape_string($conn,$_POST['aadhar']))."')";
$res=query($conn,$sql);

$sqlc1="INSERT INTO `gm_genealogy_one` (`userid`,`sponsor`,`status`,`date`) VALUES ('".$userid."','".trim(mysqli_real_escape_string($conn,$_POST['sponsor']))."','R','".date('Y-m-d')."')";
$resc1=query($conn,$sqlc1);

$sqlct="INSERT INTO `gm_count_downline`(`userid`,`number`) VALUES('".$userid."','0')";
$resct=query($conn,$sqlct);

$sqlct2="INSERT INTO `gm_total_count_downline`(`userid`,`number`) VALUES('".$userid."','0')";
$resct2=query($conn,$sqlct2);

/*-----------------Member ROI-------------------------*/
redirect('member.php');
}


if($_REQUEST['case']=='edit')
{
$sql3="UPDATE `gm_member` SET `name`='".$_POST['name']."',`email`='".mysqli_escape_string($conn,$_POST['email'])."',`phone`='".mysqli_escape_string($conn,$_POST['phone'])."',`password`='".base64_encode($_POST['password'])."',`address`='".mysqli_escape_string($conn,$_POST['address'])."',`bname`='".mysqli_escape_string($conn,$_POST['bname'])."',`branch`='".mysqli_escape_string($conn,$_POST['branch'])."',`accname`='".mysqli_escape_string($conn,$_POST['accname'])."',`accno`='".mysqli_escape_string($conn,$_POST['accno'])."',`ifscode`='".mysqli_escape_string($conn,$_POST['ifscode'])."',`pancard`='".mysqli_escape_string($conn,$_POST['pancard'])."',`aadhar`='".mysqli_escape_string($conn,$_POST['aadhar'])."',`phonepe`='".trim($_POST['phonepe'])."',`googlepe`='".trim($_POST['googlepe'])."',`paytm`='".trim($_POST['paytm'])."' WHERE `id`='".mysqli_escape_string($conn,$_REQUEST['id'])."'";
$res3=query($conn,$sql3);

redirect('member.php?m=1&page='.$_REQUEST['page']);
}


if($_REQUEST['case']=='status')
{
if($_REQUEST['st']=='A'){$st='I';}else{$st='A';}

$sql2="UPDATE `gm_member` SET `status`='".$st."' WHERE `id`='".mysqli_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2); 

redirect('member.php?page='.$_REQUEST['page']);
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_member` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql); 

redirect('member.php?'.mysqli_real_escape_string($conn,$_REQUEST['page']));
}
}
?>