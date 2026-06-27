<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_member_payment` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('payment.php');
}

if($_REQUEST['case']=='status')
{
if($_REQUEST['st']=='A'){$st='P';}else{$st='A';}
$sql="UPDATE `gm_member_payment` SET `status`='".$st."'  WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('payment.php'); 
}

?>