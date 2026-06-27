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
$sql2="SELECT * FROM `gm_settings_level` WHERE `level`='".mysqli_real_escape_string($conn,$_POST['level'])."' ";
$res2=query($conn,$sql2);
$num2=numrows($res2);
if($num2<1)
{
$sql1="INSERT INTO `gm_settings_level` (`level`,`income`) VALUES('".mysqli_real_escape_string($conn,$_POST['level'])."','".mysqli_escape_string($conn,$_POST['income'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-level.php?case=add&m=1');
}else{
redirect('settings-level.php?case=add&e=1');
}
}
}
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_level` SET `level`='".$_POST['level']."',`income`='".mysqli_real_escape_string($conn,$_POST['income'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-level.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_level` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-level.php');
}
}

?>