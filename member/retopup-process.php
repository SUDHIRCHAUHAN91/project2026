<?php
session_start();
include('../administrator/includes/function.php');
if(!isset($_SESSION['mid']))
{
redirect('index.php');
}

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_SESSION['mid'])
{
$sql1="SELECT * FROM `gm_member` WHERE `userid`='".trim($_POST['userid'])."'";
$res1=query($conn,$sql1);
$num1=numrows($res1);
if($num1>0)
{
$userid=getMember($conn,$_SESSION['mid'],'userid');
$upgrade=getSettingsUpgrade($conn,$_POST['level'],'topup');

$avaretopup=getAvailableRetopup($conn,$userid);
if($avaretopup>=$upgrade)
{
//---------------------------------------------//
$sqlc="SELECT * FROM `gm_member_retopup` WHERE `toid`='".trim($_POST['userid'])."' AND `level`='".trim($_POST['level'])."'";
$resc=query($conn,$sqlc);
$numc=numrows($resc);
if($numc<1)
{
$sql="INSERT INTO `gm_member_retopup`(`userid`,`toid`,`level`,`retopup`,`date`) VALUES('".$userid."','".trim($_POST['userid'])."','".trim($_POST['level'])."','".$upgrade."','".date('Y-m-d')."')";
$res=query($conn,$sql);

redirect('retopup.php?case=add&s=1');
}else{
redirect('retopup.php?case=add&e=2');
}
//---------------------------------------------//
}else{
redirect('retopup.php?case=add&e=1');
}
}else{
redirect('retopup.php?case=add&e=4');
}
}
}

?> 