<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
$sql2="UPDATE `gm_deposit_upi` SET `status`='C' WHERE `id`='".mysqli_escape_string($conn,$_REQUEST['id'])."' AND `orderid`='".mysqli_escape_string($conn,$_REQUEST['orderid'])."'";
$res2=query($conn,$sql2); 

redirect('payment-upi-fail.php?page='.$_REQUEST['page']);

}
?>