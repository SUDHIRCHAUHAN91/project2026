<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='add')
{
$sql1="INSERT INTO `gm_settings_fund` (`title`,`amount`,`discount`) VALUES('".mysqli_real_escape_string($conn,$_POST['title'])."','".mysqli_real_escape_string($conn,$_POST['amount'])."','".mysqli_escape_string($conn,$_POST['discount'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-fund.php?case=add&m=1');

}
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_fund` SET `title`='".mysqli_real_escape_string($conn,$_POST['title'])."',`amount`='".mysqli_real_escape_string($conn,$_POST['amount'])."',`discount`='".mysqli_real_escape_string($conn,$_POST['discount'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-fund.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_fund` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-fund.php');
}
}

?>