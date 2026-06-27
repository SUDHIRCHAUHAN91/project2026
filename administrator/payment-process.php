<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}
 
if($_SESSION['sid'])
{
if($_REQUEST['case']=='status')
{
if($_REQUEST['st']=='I'){$st='A';}else{$st='I';}

$sql="UPDATE `gm_member_payment` SET `status`='".$st."' WHERE `id`='".input(mysqli_real_escape_string($conn,$_REQUEST['id']))."'";
$res=query($conn,$sql);

redirect('payment.php?page='.$_REQUEST['page']);
}
}
?>