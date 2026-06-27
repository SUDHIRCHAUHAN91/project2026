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
$sql2="SELECT * FROM `gm_settings_epin` WHERE `noepin`='".mysqli_real_escape_string($conn,$_POST['noepin'])."' ";
$res2=query($conn,$sql2);
$num2=numrows($res2);
if($num2<1)
{
$sql1="INSERT INTO `gm_settings_epin` (`noepin`,`freepin`) VALUES('".mysqli_real_escape_string($conn,$_POST['noepin'])."','".mysqli_escape_string($conn,$_POST['freepin'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-epin.php?case=add&m=1');
}else{
redirect('settings-epin.php?case=add&e=1');
}
}
}
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_epin` SET `noepin`='".$_POST['noepin']."',`freepin`='".mysqli_real_escape_string($conn,$_POST['freepin'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-epin.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_epin` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-epin.php');
}
}

?>