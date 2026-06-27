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
$sql1="INSERT INTO `gm_settings_lifetime` (`nodirect`,`giftcard`) VALUES('".mysqli_real_escape_string($conn,$_POST['nodirect'])."','".mysqli_escape_string($conn,$_POST['giftcard'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-lifetime.php?case=add&m=1');

}
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_lifetime` SET `nodirect`='".mysqli_real_escape_string($conn,$_POST['nodirect'])."',`giftcard`='".mysqli_real_escape_string($conn,$_POST['giftcard'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-lifetime.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_lifetime` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-lifetime.php');
}
}

?>