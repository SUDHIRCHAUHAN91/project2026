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
$sql2="SELECT * FROM `gm_settings_upgrade` WHERE `level`='".mysqli_real_escape_string($conn,$_POST['level'])."' ";
$res2=query($conn,$sql2);
$num2=numrows($res2);
if($num2<1)
{
$sql1="INSERT INTO `gm_settings_upgrade` (`level`,`upgrade`) VALUES('".mysqli_real_escape_string($conn,$_POST['level'])."','".mysqli_escape_string($conn,$_POST['upgrade'])."')";
$res1=query($conn,$sql1);
 
redirect('settings-upgrade.php?case=add&m=1');
}else{
redirect('settings-upgrade.php?case=add&e=1');
}
}
}
if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_REQUEST['case']=='edit')
{
$sql2="UPDATE `gm_settings_upgrade` SET `level`='".$_POST['level']."',`upgrade`='".mysqli_real_escape_string($conn,$_POST['upgrade'])."' WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res2=query($conn,$sql2);

redirect('settings-upgrade.php');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_settings_upgrade` WHERE `id`='".mysqli_real_escape_string($conn,$_REQUEST['id'])."'";
$res=query($conn,$sql);

redirect('settings-upgrade.php');
}
}

?>