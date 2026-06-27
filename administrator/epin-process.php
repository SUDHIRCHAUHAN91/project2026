<?php
session_start();
include('includes/function.php');
if(!isset($_SESSION['sid']))
{
redirect('index.php');
}

if($_SESSION['sid'])
{
if($_REQUEST['case']=='member')
{
if($_POST['number']>0)
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".trim(mysqli_real_escape_string($conn,$_POST['userid']))."'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{

for($i=1;$i<=$_POST['number'];$i++)
{
$epin=substr(md5(rand(1111111111,9999999999)),0,15);

$sql1="SELECT * FROM `gm_epin` WHERE `epin`='".strtoupper($epin)."'";
$res1=query($conn,$sql1);
$num1=numrows($res1);
if($num1<1)
{
$sql="INSERT INTO `gm_epin`(`userid`,`toid`,`epin`,`status`,`generate`,`usedby`,`usedon`,`date`)VAlUES('".trim(mysqli_real_escape_string($conn,$_POST['userid']))."','".trim(mysqli_real_escape_string($conn,$_POST['userid']))."','".strtoupper($epin)."','A','".trim(mysqli_real_escape_string($conn,$_POST['generate']))."','".trim(mysqli_real_escape_string($conn,$_POST['usedby']))."','".trim(mysqli_real_escape_string($conn,$_POST['usedon']))."','".date('Y-m-d')."')";
$res=query($conn,$sql);
}
}
redirect('epin.php?case=member&m=1');

}else{
redirect('epin.php?case=member&e=1');
}
}else{
redirect('epin.php?case=member&g=1');
}
}


if($_REQUEST['case']=='admin')
{
if($_POST['number']>0)
{
for($i=1;$i<=$_POST['number'];$i++)
{
$epin=substr(md5(rand(1111111111,9999999999)),0,15);

$sql1="SELECT * FROM `gm_epin` WHERE `epin`='".strtoupper($epin)."'";
$res1=query($conn,$sql1);
$num1=numrows($res1);
if($num1<1)
{
$sql="INSERT INTO `gm_epin` (`epin`,`date`,`generate`) VALUES ('".strtoupper($epin)."','".date('Y-m-d')."','Administrator')";
$res=query($conn,$sql);
}
}
redirect('epin.php?case=admin&m=1');
}else{
redirect('epin.php?case=admin&g=1');
}
}

if($_REQUEST['case']=='delete')
{
$sql="DELETE FROM `gm_epin` WHERE `id`='".trim(mysqli_real_escape_string($conn,$_REQUEST['id']))."'";
$res=query($conn,$sql);

redirect('epin.php?page='.$_REQUEST['page']);
}
}
?>