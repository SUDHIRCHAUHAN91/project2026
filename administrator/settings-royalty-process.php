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
$sql1="INSERT INTO `gm_settings_royalty` (`nodirect`,`nodays`,`royalty`) VALUES('".mysqli_real_escape_string($conn,$_POST['nodirect'])."','".mysqli_escape_string($conn,$_POST['nodays'])."','".mysqli_escape_string($conn,$_POST['royalty'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-royalty.php?case=add&m=1');

}
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_royalty` SET `nodirect`='".mysqli_real_escape_string($conn,$_POST['nodirect'])."',`nodays`='".mysqli_real_escape_string($conn,$_POST['nodays'])."',`royalty`='".mysqli_real_escape_string($conn,$_POST['royalty'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-royalty.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_royalty` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-royalty.php');
}
}

?>